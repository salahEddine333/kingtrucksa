<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\PaymentWebhookEvent;
use App\Models\PaymentStatusHistory;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;

class PaymentStatusController extends Controller
{
    protected $paymentGatewayService;

    public function __construct(PaymentGatewayService $paymentGatewayService)
    {
        $this->paymentGatewayService = $paymentGatewayService;
    }

    public function index(Request $request)
    {
        $query = Transaction::with(['user', 'plan', 'paymentMethod']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('verification')) {
            $isVerified = $request->verification === 'verified';
            $query->where('is_payment_verified', $isVerified);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_id', 'like', "%{$search}%")
                    ->orWhere('transaction_id', 'like', "%{$search}%")
                    ->orWhereHas('user', function($q) use ($search) {
                        $q->where('email', 'like', "%{$search}%");
                    });
            });
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.payment-status.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'plan', 'paymentMethod', 'statusHistory']);
        $webhookEvents = PaymentWebhookEvent::where('transaction_id', $transaction->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.payment-status.show', compact('transaction', 'webhookEvents'));
    }

    public function refresh(Transaction $transaction)
    {
        try {
            $isVerified = $this->paymentGatewayService->verifyMoyasarPaymentStatus($transaction);

            if ($isVerified) {
                $transaction->markAsCompleted();
                return back()->with('success', 'Payment status verified and updated successfully.');
            } else {
                return back()->with('info', 'Payment is still pending or could not be verified.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to verify payment status: ' . $e->getMessage());
        }
    }

    public function webhookEvents(Request $request)
    {
        $query = PaymentWebhookEvent::with('transaction');

        if ($request->filled('status')) {
            $isProcessed = $request->status === 'processed';
            $query->where('processed', $isProcessed);
        }

        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        $events = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.payment-status.webhook-events', compact('events'));
    }

    public function retryWebhookEvent(PaymentWebhookEvent $event)
    {
        try {
            if (!$event->canRetry()) {
                return back()->with('error', 'This webhook event cannot be retried. Max retries reached or already processed.');
            }

            $this->processWebhookEvent($event);

            return back()->with('success', 'Webhook event retry initiated successfully.');
        } catch (\Exception $e) {
            $event->markAsFailed($e->getMessage());
            return back()->with('error', 'Webhook event retry failed: ' . $e->getMessage());
        }
    }

    public function statusHistory(Transaction $transaction)
    {
        $history = PaymentStatusHistory::where('transaction_id', $transaction->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.payment-status.history', compact('transaction', 'history'));
    }

    protected function processWebhookEvent(PaymentWebhookEvent $event): void
    {
        $eventType = $event->event_type;
        $data = $event->event_data;

        switch ($eventType) {
            case 'payment.paid':
                $this->handlePaymentPaid($event, $data);
                break;
            case 'payment.failed':
                $this->handlePaymentFailed($event, $data);
                break;
            case 'payment.refunded':
                $this->handlePaymentRefunded($event, $data);
                break;
            case 'refund.completed':
                $this->handleRefundCompleted($event, $data);
                break;
        }

        $event->markAsProcessed();
    }

    protected function handlePaymentPaid(PaymentWebhookEvent $event, array $data): void
    {
        $paymentId = $data['id'] ?? null;
        if (!$paymentId) {
            return;
        }

        $transaction = Transaction::where('transaction_id', $paymentId)->first();
        if ($transaction) {
            $transaction->markAsCompleted();
            $event->update(['transaction_id' => $transaction->id]);
        }
    }

    protected function handlePaymentFailed(PaymentWebhookEvent $event, array $data): void
    {
        $paymentId = $data['id'] ?? null;
        if (!$paymentId) {
            return;
        }

        $transaction = Transaction::where('transaction_id', $paymentId)->first();
        if ($transaction) {
            $transaction->markAsFailed();
            $event->update(['transaction_id' => $transaction->id]);
        }
    }

    protected function handlePaymentRefunded(PaymentWebhookEvent $event, array $data): void
    {
        $paymentId = $data['id'] ?? null;
        if (!$paymentId) {
            return;
        }

        $transaction = Transaction::where('transaction_id', $paymentId)->first();
        if ($transaction) {
            $refundData = $data['refunds'][0] ?? null;
            if ($refundData) {
                $refundAmount = ($refundData['amount'] ?? 0) / 100;
                $transaction->update([
                    'refund_amount' => $refundAmount,
                    'refunded_at' => now(),
                ]);
            }
            $event->update(['transaction_id' => $transaction->id]);
        }
    }

    protected function handleRefundCompleted(PaymentWebhookEvent $event, array $data): void
    {
        $paymentId = $data['payment_id'] ?? null;
        if (!$paymentId) {
            return;
        }

        $transaction = Transaction::where('transaction_id', $paymentId)->first();
        if ($transaction) {
            $refundAmount = ($data['amount'] ?? 0) / 100;
            $transaction->update([
                'status' => Transaction::STATUS_REFUNDED,
                'payment_status' => Transaction::PAYMENT_STATUS_REFUNDED,
                'refund_amount' => $refundAmount,
                'refunded_at' => now(),
            ]);
            $event->update(['transaction_id' => $transaction->id]);
        }
    }
}
