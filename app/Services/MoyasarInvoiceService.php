<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Transaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MoyasarInvoiceService
{
    protected $config;
    protected $baseUrl;
    protected $secretKey;

    public function __construct()
    {
        $this->config = config('payment_gateways.moyasar', []);
        $this->baseUrl = $this->config['api_url'] ?? 'https://api.moyasar.com/v1';
        $this->secretKey = $this->config['secret_key'] ?? '';
    }

    public function createInvoice(Transaction $transaction, array $metadata = []): Invoice
    {
        try {
            $amount = $this->formatAmount($transaction->total_amount);

            $payload = [
                'amount' => $amount,
                'currency' => $transaction->currency ?? 'SAR',
                'description' => 'Subscription Plan: ' . $transaction->plan->name,
                'callback_url' => route('subscriptions.payment-callback', ['provider' => 'moyasar']),
                'success_url' => route('subscriptions.my-subscription'),
                'expired_at' => now()->addHours(24)->toIso8601String(),
            ];

            if (!empty($metadata)) {
                $payload['metadata'] = $metadata;
            }

            $response = Http::withBasicAuth($this->secretKey, '')
                ->post($this->baseUrl . '/invoices', $payload);

            if (!$response->successful()) {
                throw new \Exception('Failed to create Moyasar invoice: ' . $response->body());
            }

            $responseData = $response->json();

            $invoice = Invoice::create([
                'moyasar_invoice_id' => $responseData['id'],
                'transaction_id' => $transaction->id,
                'amount' => $transaction->total_amount,
                'currency' => $transaction->currency,
                'status' => 'pending',
                'description' => $payload['description'],
                'payment_url' => $responseData['url'] ?? null,
                'expired_at' => now()->addHours(24),
                'metadata' => $metadata,
                'moyasar_response' => $responseData,
            ]);

            Log::info('Moyasar invoice created', [
                'invoice_id' => $invoice->id,
                'moyasar_invoice_id' => $responseData['id'],
                'transaction_id' => $transaction->id,
            ]);

            return $invoice;
        } catch (\Exception $e) {
            Log::error('Failed to create Moyasar invoice', [
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function bulkCreateInvoices(array $transactions, array $metadata = []): array
    {
        try {
            $invoices = [];

            $payload = [
                'invoices' => array_map(function (Transaction $transaction) use ($metadata) {
                    return [
                        'amount' => $this->formatAmount($transaction->total_amount),
                        'currency' => $transaction->currency ?? 'SAR',
                        'description' => 'Subscription Plan: ' . $transaction->plan->name,
                        'callback_url' => route('subscriptions.payment-callback', ['provider' => 'moyasar']),
                        'expired_at' => now()->addHours(24)->toIso8601String(),
                        'metadata' => array_merge($metadata, ['transaction_id' => $transaction->id]),
                    ];
                }, $transactions),
            ];

            $response = Http::withBasicAuth($this->secretKey, '')
                ->post($this->baseUrl . '/invoices/bulk', $payload);

            if (!$response->successful()) {
                throw new \Exception('Bulk invoice creation failed: ' . $response->body());
            }

            $responseData = $response->json();

            foreach ($responseData['invoices'] ?? [] as $index => $invoiceData) {
                if (!isset($transactions[$index])) {
                    continue;
                }

                $transaction = $transactions[$index];
                $invoice = Invoice::create([
                    'moyasar_invoice_id' => $invoiceData['id'],
                    'transaction_id' => $transaction->id,
                    'amount' => $transaction->total_amount,
                    'currency' => $transaction->currency,
                    'status' => 'pending',
                    'description' => $invoiceData['description'] ?? '',
                    'payment_url' => $invoiceData['url'] ?? null,
                    'expired_at' => now()->addHours(24),
                    'metadata' => $metadata,
                    'moyasar_response' => $invoiceData,
                ]);

                $invoices[] = $invoice;
            }

            Log::info('Bulk Moyasar invoices created', [
                'count' => count($invoices),
                'transaction_ids' => array_column($transactions, 'id'),
            ]);

            return $invoices;
        } catch (\Exception $e) {
            Log::error('Bulk invoice creation failed', [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function fetchInvoice(string $invoiceId): array
    {
        try {
            $response = Http::withBasicAuth($this->secretKey, '')
                ->get($this->baseUrl . "/invoices/{$invoiceId}");

            if (!$response->successful()) {
                throw new \Exception('Failed to fetch invoice: ' . $response->body());
            }

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Failed to fetch invoice', [
                'invoice_id' => $invoiceId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function listInvoices(int $page = 1, int $limit = 100): array
    {
        try {
            $response = Http::withBasicAuth($this->secretKey, '')
                ->get($this->baseUrl . '/invoices', [
                    'page' => $page,
                    'limit' => $limit,
                ]);

            if (!$response->successful()) {
                throw new \Exception('Failed to list invoices: ' . $response->body());
            }

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Failed to list invoices', [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function updateInvoice(string $invoiceId, array $metadata): array
    {
        try {
            $payload = ['metadata' => $metadata];

            $response = Http::withBasicAuth($this->secretKey, '')
                ->put($this->baseUrl . "/invoices/{$invoiceId}", $payload);

            if (!$response->successful()) {
                throw new \Exception('Failed to update invoice: ' . $response->body());
            }

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Failed to update invoice', [
                'invoice_id' => $invoiceId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function cancelInvoice(string $invoiceId): array
    {
        try {
            $response = Http::withBasicAuth($this->secretKey, '')
                ->put($this->baseUrl . "/invoices/{$invoiceId}/cancel");

            if (!$response->successful()) {
                throw new \Exception('Failed to cancel invoice: ' . $response->body());
            }

            $invoice = Invoice::where('moyasar_invoice_id', $invoiceId)->first();
            if ($invoice) {
                $invoice->markAsCancelled();
            }

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Failed to cancel invoice', [
                'invoice_id' => $invoiceId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function syncInvoiceStatus(Invoice $invoice): Invoice
    {
        try {
            $invoiceData = $this->fetchInvoice($invoice->moyasar_invoice_id);

            $previousStatus = $invoice->status;
            $newStatus = $invoiceData['status'] ?? 'pending';

            if ($newStatus !== $previousStatus) {
                $invoice->update([
                    'status' => $newStatus,
                    'moyasar_response' => $invoiceData,
                ]);

                if ($newStatus === 'paid') {
                    $invoice->markAsPaid();
                    $invoice->transaction->markAsCompleted();
                }

                Log::info('Invoice status synced', [
                    'invoice_id' => $invoice->id,
                    'previous_status' => $previousStatus,
                    'new_status' => $newStatus,
                ]);
            }

            return $invoice->refresh();
        } catch (\Exception $e) {
            Log::error('Failed to sync invoice status', [
                'invoice_id' => $invoice->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    protected function formatAmount(float $amount): int
    {
        $amountInHalalas = (int)round($amount * 100);
        $roundedAmount = (int)(round($amountInHalalas / 10) * 10);

        if ($roundedAmount < 100) {
            throw new \Exception('Invalid amount for SAR. Minimum amount is 1 SAR (100 halalas)');
        }

        if ($roundedAmount % 10 !== 0) {
            throw new \Exception('Invalid amount for SAR. Amount must be in increments of 0.10 SAR');
        }

        return $roundedAmount;
    }
}
