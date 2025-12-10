<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\PaymentGatewayLog;
use App\Models\Setting;
use App\Models\Invoice;
use App\Models\PaymentWebhookEvent;
use App\Models\PaymentStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentGatewayService
{
    protected $config;
    protected $invoiceService;

    public function __construct()
    {
        $this->config = config('payment_gateways');
        $this->invoiceService = new MoyasarInvoiceService();
    }

    public function createPayment(Transaction $transaction): string
    {
        $paymentMethod = $transaction->paymentMethod;

        switch ($paymentMethod->code) {
            case 'paytabs':
                return $this->createPayTabsPayment($transaction);
            case 'moyasar':
                return $this->createMoyasarPayment($transaction);
            case 'tap_payments':
                return $this->createTapPayment($transaction);
            case 'paymob':
                return $this->createPaymobPayment($transaction);
            default:
                throw new \Exception('Unsupported payment method: ' . $paymentMethod->code);
        }
    }

    public function handleCallback(Request $request): Transaction
    {
        $provider = $request->route('provider');

        switch ($provider) {
            case 'paytabs':
                return $this->handlePayTabsCallback($request);
            case 'moyasar':
                return $this->handleMoyasarCallback($request);
            case 'tap_payments':
                return $this->handleTapCallback($request);
            case 'paymob':
                return $this->handlePaymobCallback($request);
            default:
                throw new \Exception('Unknown payment provider: ' . $provider);
        }
    }

    public function refundPayment(Transaction $transaction, ?float $refundAmount = null): array
    {
        $paymentMethod = $transaction->paymentMethod;

        switch ($paymentMethod->code) {
            case 'moyasar':
                return $this->refundMoyasarPayment($transaction, $refundAmount);
            case 'paytabs':
                return $this->refundPayTabsPayment($transaction, $refundAmount);
            case 'tap_payments':
                return $this->refundTapPayment($transaction, $refundAmount);
            case 'paymob':
                return $this->refundPaymobPayment($transaction, $refundAmount);
            default:
                throw new \Exception('Unsupported refund for payment method: ' . $paymentMethod->code);
        }
    }

    protected function createPaymobPayment(Transaction $transaction): string
    {
        $config = $this->config['paymob'];
        try {
            // Step 1: Get authentication token
            $authToken = $this->getPaymobAuthToken();

            // Step 2: Create order
            $order = $this->createPaymobOrder($authToken, $transaction);

            // Step 3: Get payment key
            $paymentKey = $this->getPaymobPaymentKey($authToken, $order, $transaction);

            // Step 4: Update transaction with Paymob order ID
            $transaction->update([
                /*'transaction_id' => $order['id'],*/
                'payment_details' => [
                    'paymob_order_id' => $order['id'],
                    'payment_key' => $paymentKey,
                    'auth_token' => $authToken,
                ],
            ]);

            // Return payment URL
            return "https://ksa.paymob.com/api/acceptance/iframes/{$config['iframe_id']}?payment_token={$paymentKey}";

        } catch (\Exception $e) {
            $this->logGatewayRequest($transaction, 'paymob', 'create_payment_error', [], ['error' => $e->getMessage()]);
            throw new \Exception('Paymob payment creation failed: ' . $e->getMessage());
        }
    }

    protected function getPaymobAuthToken(): string
    {
        $config = $this->config['paymob'];

        $response = Http::post($config['api_url'] . '/auth/tokens', [
            'api_key' => $config['api_key']
        ]);

        if (!$response->successful()) {
            throw new \Exception('Failed to get Paymob auth token');
        }

        return $response->json('token');
    }

    protected function createPaymobOrder(string $authToken, Transaction $transaction): array
    {
        $config = $this->config['paymob'];
        $orderData = [
            'auth_token' => $authToken,
            'delivery_needed' => false,
            'amount_cents' => $transaction->total_amount * 100, // Convert to cents
            'currency' => $transaction->currency,
            'merchant_order_id' => $transaction->order_id,
            'items' => $this->formatOrderItems($transaction),
            'shipping_data' => [
                'apartment' => 'NA',
                'email' => 'sahamza2@gmail.com',
                'floor' => 'NA',
                'first_name' => $transaction->billing_details['name'] ?? '',
                'street' => 'NA',
                'building' => 'NA',
                'phone_number' => $transaction->user->phone ?? '',
                'postal_code' => 'NA',
                'extra_description' => 'Subscription payment',
                'city' => 'Riyadh',
                'country' => 'SA',
                'last_name' => $transaction->billing_details['name'] ?? '',
                'state' => 'Riyadh',
            ],
        ];

        $response = Http::post($config['api_url'] . '/ecommerce/orders', $orderData);

        if (!$response->successful()) {
            throw new \Exception('Failed to create Paymob order');
        }

        return $response->json();
    }

    protected function formatOrderItems(Transaction $transaction): array
    {
        return $transaction->items->map(function ($item) {
            return [
                'name' => $item->name,
                'amount_cents' => $item->total * 100,
                'description' => $item->description,
                'quantity' => $item->quantity
            ];
        })->toArray();
    }

    protected function getPaymobPaymentKey(string $authToken, array $order, Transaction $transaction): string
    {
        $config = $this->config['paymob'];

        $paymentData = [
            'auth_token' => $authToken,
            'amount_cents' => $transaction->total_amount * 100,
            'expiration' => 3600, // 1 hour
            'order_id' => $order['id'],
            'billing_data' => [
                'apartment' => 'NA',
                'email' => 'sahamza2@gmail.com' ?? '',
                'floor' => 'NA',
                'first_name' => $transaction->billing_details['name'] ?? '',
                'street' => 'NA',
                'building' => 'NA',
                'phone_number' => $transaction->user->phone ?? '',
                'shipping_method' => 'NA',
                'postal_code' => 'NA',
                'city' => 'Riyadh',
                'country' => 'SA',
                'last_name' => $transaction->billing_details['name'] ?? '',
                'state' => 'Riyadh',
            ],
            'currency' => $transaction->currency,
            'integration_id' => $config['integration_id'],
            'lock_order_when_paid' => true,
        ];

        $response = Http::post($config['api_url'] . '/acceptance/payment_keys', $paymentData);

        if (!$response->successful()) {
            throw new \Exception('Failed to get Paymob payment key');
        }

        return $response->json('token');
    }

    protected function handlePaymobCallback(Request $request): Transaction
    {
        $config = $this->config['paymob'];

        // Verify HMAC signature
        if (!$this->verifyPaymobHmac($request)) {
            throw new \Exception('Invalid Paymob HMAC signature');
        }

        $orderId = $request->get('order');
        $success = $request->get('success') === 'true';

        $transaction = Transaction::where('transaction_id', $orderId)->firstOrFail();

        $this->logGatewayRequest($transaction, 'paymob', 'callback', $request->all(), null);

        if ($success && $request->get('pending') === 'false') {
            $transaction->markAsCompleted();
        } else {
            $transaction->markAsFailed();
        }

        return $transaction;
    }

    protected function verifyPaymobHmac(Request $request): bool
    {
        $config = $this->config['paymob'];

        $hmacSecret = $config['hmac_secret'];
        $receivedHmac = $request->get('hmac');

        if (!$receivedHmac) {
            return false;
        }

        // Build the HMAC string according to Paymob documentation
        $hmacData = [
            'amount_cents',
            'created_at',
            'currency',
            'error_occured',
            'has_parent_transaction',
            'id',
            'integration_id',
            'is_3d_secure',
            'is_auth',
            'is_capture',
            'is_refunded',
            'is_standalone_payment',
            'is_voided',
            'order',
            'owner',
            'pending',
            'source_data_pan',
            'source_data_sub_type',
            'source_data_type',
            'success',
        ];

        $hmacString = '';
        foreach ($hmacData as $field) {
            $hmacString .= $request->get($field, '');
        }

        $calculatedHmac = hash_hmac('sha512', $hmacString, $hmacSecret);

        return hash_equals($calculatedHmac, $receivedHmac);
    }

    protected function createPayTabsPayment(Transaction $transaction): string
    {
        $config = $this->config['paytabs'];

        $payload = [
            'profile_id' => $config['profile_id'],
            'tran_type' => 'sale',
            'tran_class' => 'ecom',
            'cart_id' => $transaction->order_id,
            'cart_description' => 'Subscription Plan: ' . $transaction->plan->name,
            'cart_currency' => $transaction->currency,
            'cart_amount' => $transaction->total_amount,
            'customer_details' => [
                'name' => $transaction->billing_details['name'],
                'phone' => $transaction->billing_details['phone'],
                'email' => $transaction->user->email ?? '',
            ],
            'callback' => route('subscriptions.payment-callback', ['provider' => 'paytabs']),
            'return_url' => route('subscriptions.my-subscription'),
        ];

        $response = Http::withHeaders([
            'Authorization' => $config['server_key'],
            'Content-Type' => 'application/json',
        ])->post($config['api_url'] . '/payment/request', $payload);

        $this->logGatewayRequest($transaction, 'paytabs', 'create_payment', $payload, $response->json());

        if ($response->successful()) {
            $responseData = $response->json();

            $transaction->update([
                'transaction_id' => $responseData['tran_ref'],
                'payment_details' => $responseData,
            ]);

            return $responseData['redirect_url'];
        }

        throw new \Exception('PayTabs payment creation failed: ' . $response->body());
    }

    public function getMoyasarPaymentMode(): string
    {
        return Setting::get('moyasar_payment_mode', 'payment');
    }

    public function isMoyasarInvoiceMode(): bool
    {
        return $this->getMoyasarPaymentMode() === 'invoice';
    }

    public function createMoyasarPayment(Transaction $transaction): string
    {
        if ($this->isMoyasarInvoiceMode()) {
            return $this->createMoyasarInvoicePayment($transaction);
        }

        return $this->createMoyasarDirectPayment($transaction);
    }

    protected function createMoyasarInvoicePayment(Transaction $transaction): string
    {
        try {
            $invoice = $this->invoiceService->createInvoice($transaction, [
                'order_id' => $transaction->order_id,
                'user_id' => $transaction->user_id,
                'plan_id' => $transaction->plan_id,
            ]);

            $transaction->update([
                'transaction_id' => $invoice->moyasar_invoice_id,
                'payment_details' => $invoice->moyasar_response,
            ]);

            $this->logGatewayRequest($transaction, 'moyasar', 'create_invoice', [], $invoice->moyasar_response);

            return $invoice->payment_url ?? route('subscriptions.checkout', $transaction->plan);
        } catch (\Exception $e) {
            $this->logGatewayRequest($transaction, 'moyasar', 'create_invoice_error', [], ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    protected function createMoyasarDirectPayment(Transaction $transaction): string
    {
        $config = $this->config['moyasar'];

        try {
            // Format and validate amount
            $amount = $this->formatMoyasarAmount($transaction->total_amount);

            $payload = [
                'amount' => $amount,
                'currency' => $transaction->currency,
                'description' => 'Subscription Plan: ' . $transaction->plan->name,
                'callback_url' => route('subscriptions.payment-callback', ['provider' => 'moyasar']),
                'source' => [
                    'type' => 'creditcard'
                ],
                'metadata' => [
                    'order_id' => $transaction->order_id,
                    'user_id' => $transaction->user_id,
                    'plan_id' => $transaction->plan_id,
                ]
            ];

            $response = Http::withBasicAuth($config['secret_key'], '')
                ->post($config['api_url'] . '/payments', $payload);

            $this->logGatewayRequest($transaction, 'moyasar', 'create_payment', $payload, $response->json());

            if (!$response->successful()) {
                $errorBody = $response->body();
                $errorData = $response->json();

                // Format error message with details
                $errorMessage = 'Moyasar payment creation failed';
                if (is_array($errorData) && isset($errorData['message'])) {
                    $errorMessage .= ': ' . $errorData['message'];
                    if (isset($errorData['errors']) && is_array($errorData['errors'])) {
                        $errors = array_map(function($field, $messages) {
                            $msgs = is_array($messages) ? implode(', ', $messages) : $messages;
                            return "$field: $msgs";
                        }, array_keys($errorData['errors']), $errorData['errors']);
                        $errorMessage .= ' (' . implode('; ', $errors) . ')';
                    }
                } else {
                    $errorMessage .= ': ' . $errorBody;
                }

                throw new \Exception($errorMessage);
            }

            $responseData = $response->json();

            if (!isset($responseData['id'])) {
                throw new \Exception('Invalid Moyasar response: missing payment ID');
            }

            $transaction->update([
                'transaction_id' => $responseData['id'],
                'payment_details' => $responseData,
            ]);

            if (isset($responseData['source']['transaction_url'])) {
                return $responseData['source']['transaction_url'];
            }

            throw new \Exception('No transaction URL in Moyasar response');
        } catch (\Exception $e) {
            $this->logGatewayRequest($transaction, 'moyasar', 'create_payment_error', $payload ?? [], ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function verifyMoyasarPaymentStatus(Transaction $transaction): bool
    {
        try {
            $paymentId = $transaction->transaction_id;
            if (!$paymentId) {
                return false;
            }

            $config = $this->config['moyasar'];
            $response = Http::withBasicAuth($config['secret_key'], '')
                ->get($config['api_url'] . "/payments/{$paymentId}");

            if (!$response->successful()) {
                return false;
            }

            $paymentData = $response->json();
            $status = $paymentData['status'] ?? null;

            $transaction->update([
                'payment_gateway_status' => $status,
                'last_status_check_at' => now(),
            ]);

            if ($status === 'paid') {
                $transaction->update(['is_payment_verified' => true]);
                return true;
            }

            return false;
        } catch (\Exception $e) {
            Log::error('Failed to verify Moyasar payment status', [
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function createMoyasarPaymentWithCard(Transaction $transaction, array $cardDetails): string
    {
        $config = $this->config['moyasar'];

        try {
            $this->validateCardDetails($cardDetails);

            $amount = $this->formatMoyasarAmount($transaction->total_amount);

            $payload = [
                'amount' => $amount,
                'currency' => $transaction->currency,
                'description' => 'Subscription Plan: ' . $transaction->plan->name,
                'callback_url' => route('subscriptions.payment-callback', ['provider' => 'moyasar']),
                'source' => [
                    'type' => 'creditcard',
                    'name' => $cardDetails['name'],
                    'number' => $cardDetails['number'],
                    'month' => (int)$cardDetails['month'],
                    'year' => (int)('20' . $cardDetails['year']),
                    'cvc' => $cardDetails['cvc'],
                    '3ds' => true
                ],
                'metadata' => [
                    'order_id' => $transaction->order_id,
                    'user_id' => $transaction->user_id,
                    'plan_id' => $transaction->plan_id,
                ]
            ];

            $response = Http::withBasicAuth($config['secret_key'], '')
                ->post($config['api_url'] . '/payments', $payload);

            $payloadForLogging = $payload;
            $payloadForLogging['source']['number'] = 'MASKED_' . substr($cardDetails['number'], -4);
            $payloadForLogging['source']['cvc'] = '***';
            $this->logGatewayRequest($transaction, 'moyasar', 'create_payment_with_card', $payloadForLogging, $response->json());

            if (!$response->successful()) {
                $errorBody = $response->body();
                $errorData = $response->json();

                $errorMessage = 'Moyasar payment creation failed';
                if (is_array($errorData) && isset($errorData['message'])) {
                    $errorMessage .= ': ' . $errorData['message'];
                    if (isset($errorData['errors']) && is_array($errorData['errors'])) {
                        $errors = array_map(function($field, $messages) {
                            $msgs = is_array($messages) ? implode(', ', $messages) : $messages;
                            return "$field: $msgs";
                        }, array_keys($errorData['errors']), $errorData['errors']);
                        $errorMessage .= ' (' . implode('; ', $errors) . ')';
                    }
                } else {
                    $errorMessage .= ': ' . $errorBody;
                }

                throw new \Exception($errorMessage);
            }

            $responseData = $response->json();

            if (!isset($responseData['id'])) {
                throw new \Exception('Invalid Moyasar response: missing payment ID');
            }

            $transaction->update([
                'transaction_id' => $responseData['id'],
                'payment_details' => $responseData,
            ]);

            $paymentStatus = isset($responseData['status']) ? $responseData['status'] : null;

            if ($paymentStatus === 'failed') {
                $errorMessage = $this->extractMoyasarErrorMessage($responseData);
                throw new \Exception($errorMessage);
            }

            if (isset($responseData['source']['transaction_url']) && !empty($responseData['source']['transaction_url'])) {
                return $responseData['source']['transaction_url'];
            }

            if ($paymentStatus === 'paid') {
                return route('subscriptions.my-subscription');
            }

            throw new \Exception('Unable to process Moyasar payment: no redirect URL available');
        } catch (\Exception $e) {
            $payloadForLogging = isset($payload) ? $payload : [];
            if (isset($payloadForLogging['source'])) {
                $payloadForLogging['source']['number'] = 'MASKED';
                $payloadForLogging['source']['cvc'] = 'MASKED';
            }
            $this->logGatewayRequest($transaction, 'moyasar', 'create_payment_with_card_error', $payloadForLogging, ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    protected function validateCardDetails(array $cardDetails): void
    {
        $required = ['name', 'number', 'month', 'year', 'cvc'];
        foreach ($required as $field) {
            if (empty($cardDetails[$field])) {
                throw new \Exception("Missing required card detail: $field");
            }
        }

        if (!preg_match('/^[a-zA-Z\s]{3,}$/', $cardDetails['name'])) {
            throw new \Exception('Invalid cardholder name');
        }

        if (!preg_match('/^\d{13,19}$/', $cardDetails['number'])) {
            throw new \Exception('Invalid card number format');
        }

        if (!$this->luhnCheck($cardDetails['number'])) {
            throw new \Exception('Invalid card number');
        }

        $month = (int)$cardDetails['month'];
        if ($month < 1 || $month > 12) {
            throw new \Exception('Invalid expiry month');
        }

        $year = (int)$cardDetails['year'];
        if ($year < 0 || $year > 99) {
            throw new \Exception('Invalid expiry year');
        }

        if (!preg_match('/^\d{3,4}$/', $cardDetails['cvc'])) {
            throw new \Exception('Invalid CVC format');
        }
    }

    protected function luhnCheck(string $number): bool
    {
        $sum = 0;
        $isEven = false;

        for ($i = strlen($number) - 1; $i >= 0; $i--) {
            $digit = (int)$number[$i];

            if ($isEven) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }

            $sum += $digit;
            $isEven = !$isEven;
        }

        return $sum % 10 === 0;
    }

    protected function extractMoyasarErrorMessage(array $responseData): string
    {
        if (isset($responseData['source']['message']) && !empty($responseData['source']['message'])) {
            $message = $responseData['source']['message'];

            $errorMap = [
                'BLOCKED: CARD COUNTRY NOT ALLOWED' => 'Your card country is not allowed for this transaction. Please use a different card.',
                'BLOCKED' => 'Your card has been blocked. Please contact your bank.',
                'DECLINED' => 'Your card has been declined. Please try another payment method.',
                'EXPIRED_CARD' => 'Your card has expired. Please use a different card.',
                'INSUFFICIENT_FUNDS' => 'Insufficient funds on your card. Please check your balance.',
                'LOST_CARD' => 'Your card has been reported as lost. Please contact your bank.',
                'STOLEN_CARD' => 'Your card has been reported as stolen. Please contact your bank.',
                'INVALID_CVV' => 'Invalid CVV code. Please check your card details.',
                'INVALID_EXPIRY_DATE' => 'Invalid expiry date. Please check your card details.',
            ];

            foreach ($errorMap as $key => $userMessage) {
                if (strpos(strtoupper($message), $key) !== false) {
                    return $userMessage;
                }
            }

            return 'Payment failed: ' . $message;
        }

        return 'Payment processing failed. Please try again.';
    }

    protected function formatMoyasarAmount(float $amount): int
    {
        // Convert amount to halalas (cents)
        $amountInHalalas = (int)round($amount * 100);

        // Round to nearest 10 halalas (Moyasar requirement)
        $roundedAmount = (int)(round($amountInHalalas / 10) * 10);

        // Validate minimum amount (1 SAR = 100 halalas)
        if ($roundedAmount < 100) {
            throw new \Exception('Invalid amount for SAR. Minimum amount is 1 SAR (100 halalas)');
        }

        // Ensure amount ends with 0 (must be divisible by 10)
        if ($roundedAmount % 10 !== 0) {
            throw new \Exception('Invalid amount for SAR. Amount must be in increments of 0.10 SAR');
        }

        return $roundedAmount;
    }

    protected function createTapPayment(Transaction $transaction): string
    {
        $config = $this->config['tap_payments'];

        $payload = [
            'amount' => $transaction->total_amount,
            'currency' => $transaction->currency,
            'threeDSecure' => true,
            'save_card' => false,
            'description' => 'Subscription Plan: ' . $transaction->plan->name,
            'statement_descriptor' => 'Subscription Payment',
            'metadata' => [
                'order_id' => $transaction->order_id,
                'user_id' => $transaction->user_id,
            ],
            'reference' => [
                'transaction' => $transaction->order_id,
                'order' => $transaction->order_id,
            ],
            'receipt' => [
                'email' => true,
                'sms' => true,
            ],
            'customer' => [
                'first_name' => $transaction->billing_details['name'],
                'phone' => [
                    'country_code' => '966',
                    'number' => $transaction->billing_details['phone'],
                ],
            ],
            'source' => [
                'id' => 'src_card'
            ],
            'post' => [
                'url' => route('subscriptions.payment-callback', ['provider' => 'tap_payments'])
            ],
            'redirect' => [
                'url' => route('subscriptions.my-subscription')
            ]
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $config['secret_key'],
            'Content-Type' => 'application/json',
        ])->post($config['api_url'] . '/charges', $payload);

        $this->logGatewayRequest($transaction, 'tap_payments', 'create_payment', $payload, $response->json());

        if ($response->successful()) {
            $responseData = $response->json();

            $transaction->update([
                'transaction_id' => $responseData['id'],
                'payment_details' => $responseData,
            ]);

            return $responseData['transaction']['url'];
        }

        throw new \Exception('Tap Payments creation failed: ' . $response->body());
    }

    protected function handlePayTabsCallback(Request $request): Transaction
    {
        $tranRef = $request->get('tranRef');
        $transaction = Transaction::where('transaction_id', $tranRef)->firstOrFail();

        $this->logGatewayRequest($transaction, 'paytabs', 'callback', $request->all(), null);

        if ($request->get('respStatus') === 'A') {
            $transaction->markAsCompleted();
        } else {
            $transaction->markAsFailed();
        }

        return $transaction;
    }

    private function getAllIdParameters(Request $request): array
    {
        $ids = [];

        // Get the raw query string
        $queryString = $_SERVER['QUERY_STRING'] ?? '';

        logger('Raw query string: ' . $queryString);

        // Parse all id parameters using improved regex
        if (preg_match_all('/(?:^|&)id=([^&]*)/', $queryString, $matches)) {
            $ids = $matches[1];

            // URL decode each ID
            $ids = array_map('urldecode', $ids);
        }

        logger('Extracted IDs:', $ids);

        return $ids;
    }

    protected function handleMoyasarCallback(Request $request): Transaction
    {
        $ids = $this->getAllIdParameters($request);

        $idParam = $ids[0] ?? $request->get('id');
        $paymentId = $request->get('payment_id');

        if (!$idParam && !$paymentId) {
            throw new \Exception('Moyasar callback missing ID parameter');
        }

        $transaction = null;

        // First priority: try payment_id if available (from new SDK with payment ID in callback)
        if ($paymentId) {
            $transaction = Transaction::where('transaction_id', $paymentId)->first();
        }

        // Try to find transaction by transaction_id column (Moyasar payment ID)
        if (!$transaction && $idParam) {
            $transaction = Transaction::where('transaction_id', $idParam)->first();
        }

        // Fallback: check if it's a transaction UUID (new SDK redirect pattern with transaction ID)
        if (!$transaction && $idParam) {
            $transaction = Transaction::where('id', $idParam)->first();
        }

        // Fallback: search in payment_details JSON for backward compatibility
        if (!$transaction && $idParam) {
            $transaction = Transaction::whereJsonContains('payment_details->id', $idParam)->first();
        }

        if (!$transaction) {
            throw new \Exception('Transaction not found for ID: ' . ($paymentId ?: $idParam));
        }

        $this->logGatewayRequest($transaction, 'moyasar', 'callback', $request->all(), null);

        $status = $request->get('status');

        // For new SDK redirect, we need to check payment status via Moyasar API
        // The new SDK may not include status in callback, so we query Moyasar's payments API
        if (!$status) {
            try {
                // If we don't have a transaction_id yet, query Moyasar API for recent payments
                // matching this transaction's order_id
                if (!$transaction->transaction_id && $transaction->order_id) {
                    $this->fetchMoyasarPaymentByOrderId($transaction);
                }

                // Now verify the payment status
                if ($transaction->transaction_id) {
                    $isVerified = $this->verifyMoyasarPaymentStatus($transaction);
                    if ($isVerified) {
                        $status = 'paid';
                    } else {
                        $status = 'failed';
                    }
                } else {
                    // Still no payment ID found, mark as failed
                    $status = 'failed';
                }
            } catch (\Exception $e) {
                Log::warning('Failed to verify Moyasar payment status', [
                    'transaction_id' => $transaction->id,
                    'error' => $e->getMessage()
                ]);
                $status = 'failed';
            }
        }

        if ($status === 'paid') {
            $transaction->markAsCompleted();
        } elseif ($status === 'failed' || $status === 'cancelled') {
            $transaction->markAsFailed();
        } else {
            Log::warning('Moyasar callback with unexpected status', [
                'id' => $idParam,
                'payment_id' => $paymentId,
                'status' => $status
            ]);
            $transaction->markAsFailed();
        }

        return $transaction;
    }

    protected function fetchMoyasarPaymentByOrderId(Transaction $transaction): void
    {
        try {
            $config = $this->config['moyasar'];
            $orderId = $transaction->order_id;

            // Query Moyasar API for payments - fetch recent payments
            $response = Http::withBasicAuth($config['secret_key'], '')
                ->get($config['api_url'] . '/payments', [
                    'limit' => 10,
                    'skip' => 0,
                ]);

            if ($response->successful()) {
                $payments = $response->json('data', []);

                // Look for a payment matching this order ID that was recently created
                foreach ($payments as $payment) {
                    if (isset($payment['metadata']['order_id']) && $payment['metadata']['order_id'] === $orderId) {
                        // Found matching payment
                        $transaction->update([
                            'transaction_id' => $payment['id'],
                            'payment_details' => array_merge(
                                $transaction->payment_details ?? [],
                                $payment
                            ),
                        ]);
                        return;
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('Failed to fetch Moyasar payment by order ID', [
                'order_id' => $transaction->order_id,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function handleMoyasarWebhook(Request $request): void
    {
        try {
            $event = $request->get('event');
            $data = $request->get('data');

            switch ($event) {
                case 'payment.paid':
                    $this->handleMoyasarPaymentPaid($data);
                    break;
                case 'payment.failed':
                    $this->handleMoyasarPaymentFailed($data);
                    break;
                case 'payment.refunded':
                    $this->handleMoyasarPaymentRefunded($data);
                    break;
                case 'refund.completed':
                    $this->handleMoyasarRefundCompleted($data);
                    break;
                default:
                    Log::warning('Unknown Moyasar webhook event', ['event' => $event]);
            }
        } catch (\Exception $e) {
            Log::error('Error processing Moyasar webhook', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    protected function handleMoyasarPaymentPaid(array $data): void
    {
        $paymentId = $data['id'] ?? null;
        if (!$paymentId) {
            return;
        }

        $transaction = Transaction::where('transaction_id', $paymentId)->first();
        if (!$transaction) {
            $transaction = Transaction::whereJsonContains('payment_details->id', $paymentId)->first();
        }

        if ($transaction) {
            $transaction->markAsCompleted();
            $this->logGatewayRequest($transaction, 'moyasar', 'webhook_payment_paid', $data, null);
        }
    }

    protected function handleMoyasarPaymentFailed(array $data): void
    {
        $paymentId = $data['id'] ?? null;
        if (!$paymentId) {
            return;
        }

        $transaction = Transaction::where('transaction_id', $paymentId)->first();
        if (!$transaction) {
            $transaction = Transaction::whereJsonContains('payment_details->id', $paymentId)->first();
        }

        if ($transaction) {
            $transaction->markAsFailed();
            $this->logGatewayRequest($transaction, 'moyasar', 'webhook_payment_failed', $data, null);
        }
    }

    protected function handleMoyasarPaymentRefunded(array $data): void
    {
        $paymentId = $data['id'] ?? null;
        if (!$paymentId) {
            return;
        }

        $transaction = Transaction::where('transaction_id', $paymentId)->first();
        if (!$transaction) {
            $transaction = Transaction::whereJsonContains('payment_details->id', $paymentId)->first();
        }

        if ($transaction) {
            $refundData = $data['refunds'][0] ?? null;
            if ($refundData) {
                $refundAmount = ($refundData['amount'] ?? 0) / 100;
                $transaction->update([
                    'refund_amount' => $refundAmount,
                    'refunded_at' => now(),
                    'payment_details' => array_merge(
                        $transaction->payment_details ?? [],
                        ['last_refund' => $refundData]
                    ),
                ]);
            }
            $this->logGatewayRequest($transaction, 'moyasar', 'webhook_payment_refunded', $data, null);
        }
    }

    protected function handleMoyasarRefundCompleted(array $data): void
    {
        $refundId = $data['id'] ?? null;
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
                'payment_details' => array_merge(
                    $transaction->payment_details ?? [],
                    ['refund_completed' => $data]
                ),
                'meta_data' => array_merge(
                    $transaction->meta_data ?? [],
                    [
                        'refund_completed_at' => now(),
                        'refund_id' => $refundId,
                    ]
                ),
            ]);
            $this->logGatewayRequest($transaction, 'moyasar', 'webhook_refund_completed', $data, null);
        }
    }

    protected function handleTapCallback(Request $request): Transaction
    {
        $chargeId = $request->get('tap_id');
        $transaction = Transaction::where('transaction_id', $chargeId)->firstOrFail();

        $this->logGatewayRequest($transaction, 'tap_payments', 'callback', $request->all(), null);

        if ($request->get('status') === 'CAPTURED') {
            $transaction->markAsCompleted();
        } else {
            $transaction->markAsFailed();
        }

        return $transaction;
    }

    protected function logGatewayRequest(Transaction $transaction, string $provider, string $eventType, array $requestData, ?array $responseData): void
    {
        PaymentGatewayLog::create([
            'transaction_id' => $transaction->id,
            'provider' => $provider,
            'event_type' => $eventType,
            'status' => $responseData ? 'success' : 'pending',
            'request_data' => $requestData,
            'response_data' => $responseData,
        ]);
    }

    protected function refundMoyasarPayment(Transaction $transaction, ?float $refundAmount = null): array
    {
        try {
            if (!$transaction->transaction_id) {
                throw new \Exception('Transaction ID not found for Moyasar payment');
            }

            $config = $this->config['moyasar'];
            $amount = $refundAmount ? (int)($refundAmount * 100) : (int)($transaction->total_amount * 100);

            $payload = [
                'amount' => $amount,
            ];

            $response = Http::withBasicAuth($config['secret_key'], '')
                ->post($config['api_url'] . "/payments/{$transaction->transaction_id}/refund", $payload);

            $this->logGatewayRequest($transaction, 'moyasar', 'refund_request', $payload, $response->json());

            if ($response->successful()) {
                $responseData = $response->json();

                $refundedAmount = $refundAmount ?? $transaction->total_amount;
                $refundData = $transaction->payment_details ?? [];
                $refundData['refund_id'] = $responseData['id'] ?? null;
                $refundData['refund_amount'] = $refundedAmount;
                $refundData['refund_timestamp'] = now()->timestamp;

                $transaction->update([
                    'status' => Transaction::STATUS_REFUNDED,
                    'payment_status' => Transaction::PAYMENT_STATUS_REFUNDED,
                    'payment_details' => $refundData,
                    'meta_data' => array_merge($transaction->meta_data ?? [], [
                        'refunded_at' => now(),
                        'refund_amount' => $refundedAmount,
                        'refund_response' => $responseData,
                    ]),
                ]);

                return [
                    'success' => true,
                    'refund_id' => $responseData['id'] ?? null,
                    'amount' => $refundedAmount,
                    'message' => 'Refund processed successfully',
                ];
            }

            throw new \Exception('Moyasar refund failed: ' . $response->body());
        } catch (\Exception $e) {
            $this->logGatewayRequest($transaction, 'moyasar', 'refund_error', [], ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    protected function refundPayTabsPayment(Transaction $transaction, ?float $refundAmount = null): array
    {
        try {
            if (!$transaction->transaction_id) {
                throw new \Exception('Transaction ID not found for PayTabs payment');
            }

            $config = $this->config['paytabs'];

            $payload = [
                'profile_id' => $config['profile_id'],
                'tran_ref' => $transaction->transaction_id,
                'amount' => $refundAmount ?? $transaction->total_amount,
            ];

            $response = Http::withHeaders([
                'Authorization' => $config['server_key'],
                'Content-Type' => 'application/json',
            ])->post($config['api_url'] . '/refund', $payload);

            $this->logGatewayRequest($transaction, 'paytabs', 'refund_request', $payload, $response->json());

            if ($response->successful()) {
                $responseData = $response->json();
                $refundedAmount = $refundAmount ?? $transaction->total_amount;

                $transaction->update([
                    'status' => Transaction::STATUS_REFUNDED,
                    'payment_status' => Transaction::PAYMENT_STATUS_REFUNDED,
                    'payment_details' => array_merge($transaction->payment_details ?? [], $responseData),
                    'meta_data' => array_merge($transaction->meta_data ?? [], [
                        'refunded_at' => now(),
                        'refund_amount' => $refundedAmount,
                    ]),
                ]);

                return [
                    'success' => true,
                    'refund_id' => $responseData['tran_ref'] ?? null,
                    'amount' => $refundedAmount,
                    'message' => 'Refund processed successfully',
                ];
            }

            throw new \Exception('PayTabs refund failed: ' . $response->body());
        } catch (\Exception $e) {
            $this->logGatewayRequest($transaction, 'paytabs', 'refund_error', [], ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    protected function refundTapPayment(Transaction $transaction, ?float $refundAmount = null): array
    {
        try {
            if (!$transaction->transaction_id) {
                throw new \Exception('Transaction ID not found for Tap payment');
            }

            $config = $this->config['tap_payments'];
            $refundedAmount = $refundAmount ?? $transaction->total_amount;

            $payload = [
                'amount' => $refundedAmount,
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $config['secret_key'],
                'Content-Type' => 'application/json',
            ])->post($config['api_url'] . "/charges/{$transaction->transaction_id}/refund", $payload);

            $this->logGatewayRequest($transaction, 'tap_payments', 'refund_request', $payload, $response->json());

            if ($response->successful()) {
                $responseData = $response->json();

                $transaction->update([
                    'status' => Transaction::STATUS_REFUNDED,
                    'payment_status' => Transaction::PAYMENT_STATUS_REFUNDED,
                    'payment_details' => array_merge($transaction->payment_details ?? [], $responseData),
                    'meta_data' => array_merge($transaction->meta_data ?? [], [
                        'refunded_at' => now(),
                        'refund_amount' => $refundedAmount,
                    ]),
                ]);

                return [
                    'success' => true,
                    'refund_id' => $responseData['id'] ?? null,
                    'amount' => $refundedAmount,
                    'message' => 'Refund processed successfully',
                ];
            }

            throw new \Exception('Tap refund failed: ' . $response->body());
        } catch (\Exception $e) {
            $this->logGatewayRequest($transaction, 'tap_payments', 'refund_error', [], ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    protected function refundPaymobPayment(Transaction $transaction, ?float $refundAmount = null): array
    {
        try {
            if (!$transaction->transaction_id) {
                throw new \Exception('Transaction ID not found for Paymob payment');
            }

            $config = $this->config['paymob'];
            $refundedAmount = $refundAmount ?? $transaction->total_amount;

            $payload = [
                'auth_token' => $this->getPaymobAuthToken(),
                'transaction_id' => $transaction->transaction_id,
                'amount_cents' => (int)($refundedAmount * 100),
            ];

            $response = Http::post($config['api_url'] . '/acceptance/void_refund', $payload);

            $this->logGatewayRequest($transaction, 'paymob', 'refund_request', $payload, $response->json());

            if ($response->successful()) {
                $responseData = $response->json();

                $transaction->update([
                    'status' => Transaction::STATUS_REFUNDED,
                    'payment_status' => Transaction::PAYMENT_STATUS_REFUNDED,
                    'payment_details' => array_merge($transaction->payment_details ?? [], $responseData),
                    'meta_data' => array_merge($transaction->meta_data ?? [], [
                        'refunded_at' => now(),
                        'refund_amount' => $refundedAmount,
                    ]),
                ]);

                return [
                    'success' => true,
                    'refund_id' => $responseData['id'] ?? null,
                    'amount' => $refundedAmount,
                    'message' => 'Refund processed successfully',
                ];
            }

            throw new \Exception('Paymob refund failed: ' . $response->body());
        } catch (\Exception $e) {
            $this->logGatewayRequest($transaction, 'paymob', 'refund_error', [], ['error' => $e->getMessage()]);
            throw $e;
        }
    }
}
