<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\User;
use App\Models\Transaction;
use App\Models\UserSubscription;
use App\Models\PaymentMethod;
use App\Services\PaymentGatewayService;
use App\Services\SubscriptionService;
use App\Http\Requests\SubscriptionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    protected $subscriptionService;
    protected $paymentGatewayService;

    public function __construct(
        SubscriptionService $subscriptionService,
        PaymentGatewayService $paymentGatewayService
    ) {
        $this->subscriptionService = $subscriptionService;
        $this->paymentGatewayService = $paymentGatewayService;
    }

    public function index()
    {
        $plans = Plan::where('is_active', true)
            ->where('slug', '!=', 'free')
            ->with('translation')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $userSubscription = null;
        if (Auth::check()) {
            $userSubscription = UserSubscription::where('user_id', Auth::id())
                ->where('status', 'active')
                ->with('plan')
                ->first();
        }

        return view('subscriptions.index', compact('plans', 'userSubscription'));
    }

    public function show(Plan $plan)
    {
        $plan->load('translation');
        $paymentMethods = PaymentMethod::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('subscriptions.show', compact('plan', 'paymentMethods'));
    }

    public function checkout(Plan $plan, Request $request)
    {
        $this->validate($request, [
            'billing_cycle' => 'required|in:monthly,annual,lifetime,validity_days',
            'payment_method_id' => 'required|exists:payment_methods,id'
        ], [
            'billing_cycle.required' => __('validation.custom.billing_cycle.required'),
            'billing_cycle.in' => __('validation.custom.billing_cycle.in'),
            'payment_method_id.required' => __('validation.custom.payment_method_id.required'),
            'payment_method_id.exists' => __('validation.custom.payment_method_id.exists'),
        ]);

        $user = Auth::user();
        $paymentMethod = PaymentMethod::findOrFail($request->payment_method_id);

        // Calculate pricing based on billing cycle
        $amount = $this->calculatePlanAmount($plan, $request->billing_cycle);
        $feeAmount = $paymentMethod->calculateFee($amount);
        $totalAmount = $amount + $feeAmount;

        // Validate amount before processing
        try {
            $this->validatePaymentAmount($totalAmount, $paymentMethod);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        // Create transaction
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'payment_method_id' => $paymentMethod->id,
            'order_id' => 'SUB-' . time() . '-' . $user->id,
            'amount' => $amount,
            'fee_amount' => $feeAmount,
            'total_amount' => $totalAmount,
            'currency' => 'SAR',
            'status' => Transaction::STATUS_PENDING,
            'payment_status' => Transaction::PAYMENT_STATUS_PENDING,
            'billing_cycle' => $request->billing_cycle,
            'billing_details' => [
                'name' => $user->name,
                'phone' => $user->phone,
                'user_type' => $user->user_type,
                'company_name' => $user->company_name,
            ],
            'expires_at' => now()->addHours(24),
        ]);

        // Create transaction items
        $transaction->items()->create([
            'itemable_type' => Plan::class,
            'itemable_id' => $plan->id,
            'name' => $plan->name,
            'description' => "Subscription to {$plan->name} plan ({$request['billing_cycle']})",
            'unit_price' => $amount,
            'quantity' => 1,
            'subtotal' => $amount,
            'total' => $amount,
        ]);

        // If direct payment method, show confirmation page
        if ($paymentMethod->code === 'direct_payment') {
            return view('subscriptions.direct-payment', compact('transaction', 'plan'));
        }

        // For Moyasar, check if iframe mode is enabled
        if ($paymentMethod->code === 'moyasar') {
            $useIframe = $paymentMethod->configuration['use_iframe'] ?? false;
            $publishableKey = $paymentMethod->configuration['publishable_key'] ?? null;
            $publicKey = config('payment_gateways.moyasar.public_key');

            if ($useIframe) {
                if (!$publishableKey) {
                    $transaction->markAsFailed();
                    return back()->with('error', __('messages.payment_method_not_configured', ['method' => 'Moyasar (iFrame Mode)']));
                }
                return view('subscriptions.checkout-moyasar-iframe', compact('transaction', 'plan'));
            } else {
                if (!$publicKey) {
                    $transaction->markAsFailed();
                    return back()->with('error', __('messages.payment_method_not_configured', ['method' => 'Moyasar']));
                }
                return view('subscriptions.checkout-moyasar', compact('transaction', 'plan'));
            }
        }

        // Process payment gateway
        try {
            $paymentUrl = $this->paymentGatewayService->createPayment($transaction);
            return redirect($paymentUrl);
        } catch (\Exception $e) {
            $transaction->markAsFailed();
            return back()->with('error', __('messages.payment_processing_failed', ['error' => $e->getMessage()]));
        }
    }

    public function processMoyasarPayment(Transaction $transaction, Request $request)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $this->validate($request, [
            'cardholder_name' => 'required|string|regex:/^[a-zA-Z\s]{3,}$/',
            'card_number' => 'required|string|regex:/^\d{13,19}$/',
            'expiry_month' => 'required|numeric|min:1|max:12',
            'expiry_year' => 'required|numeric|min:0|max:99',
            'cvc' => 'required|string|regex:/^\d{3,4}$/',
        ], [
            'cardholder_name.regex' => __('subscription_checkout.invalid_cardholder_name'),
            'card_number.regex' => __('subscription_checkout.invalid_card_number'),
            'expiry_month.numeric' => __('subscription_checkout.invalid_expiry_date'),
            'expiry_year.numeric' => __('subscription_checkout.invalid_expiry_date'),
            'cvc.regex' => __('subscription_checkout.invalid_cvc'),
        ]);

        try {
            $cardDetails = [
                'name' => $request->cardholder_name,
                'number' => preg_replace('/\s/', '', $request->card_number),
                'month' => str_pad($request->expiry_month, 2, '0', STR_PAD_LEFT),
                'year' => str_pad($request->expiry_year, 2, '0', STR_PAD_LEFT),
                'cvc' => $request->cvc,
            ];

            $paymentUrl = $this->paymentGatewayService->createMoyasarPaymentWithCard($transaction, $cardDetails);

            return response()->json([
                'success' => true,
                'redirect_url' => $paymentUrl
            ]);
        } catch (\Exception $e) {
            $transaction->markAsFailed();
            \Log::error('Moyasar payment processing failed', [
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function processMoyasarIframePayment(Transaction $transaction, Request $request)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $this->validate($request, [
            'payment_id' => 'required|string',
            'payment_source' => 'required|string',
        ]);

        try {
            $transaction->update([
                'transaction_id' => $request->payment_id,
                'payment_source_type' => $request->payment_source,
            ]);

            $isVerified = $this->paymentGatewayService->verifyMoyasarPaymentStatus($transaction);

            if (!$isVerified) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.payment_verification_failed')
                ], 422);
            }

            if ($transaction->isCompleted()) {
                $this->subscriptionService->activateSubscription($transaction);
            }

            return response()->json([
                'success' => true,
                'redirect_url' => route('subscriptions.my-subscription')
            ]);
        } catch (\Exception $e) {
            $transaction->markAsFailed();
            \Log::error('Moyasar iframe payment processing failed', [
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function confirmDirectPayment(Transaction $transaction, Request $request)
    {
        $this->validate($request, [
            'notes.txt' => 'nullable|string|max:1000'
        ], [
            'notes.txt.string' => __('validation.custom.notes.txt.string'),
            'notes.txt.max' => __('validation.custom.notes.txt.max'),
        ]);

        $transaction->update([
            'status' => Transaction::STATUS_PROCESSING,
            'payment_details' => [
                'method' => 'direct_payment',
//                'transfer_reference' => $request->transfer_reference,
                'transfer_date' => now(),
                'notes.txt' => $request->notes,
                'submitted_at' => now(),
            ],
        ]);

        return redirect()->route('subscriptions.my-subscription')
            ->with('success', __('messages.direct_payment_submitted'));
    }

    public function paymentCallback(Request $request)
    {
        try {
            $transaction = $this->paymentGatewayService->handleCallback($request);

            if ($transaction->isCompleted()) {
                $this->subscriptionService->activateSubscription($transaction);
                return redirect()->route('subscriptions.my-subscription')
                    ->with('success', __('messages.payment_successful_subscription_activated'));
            } else {
                return redirect()->route('subscriptions.index')
                    ->with('error', __('messages.payment_failed_try_again'));
            }
        } catch (\Exception $e) {
            return redirect()->route('subscriptions.index')
                ->with('error', __('messages.payment_processing_error', ['error' => $e->getMessage()]));
        }
    }

    public function mySubscription()
    {
        $user = Auth::user();
        $currentSubscription = UserSubscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->with(['plan', 'plan.translation'])
            ->first();

//        dd($currentSubscription);

        $subscriptionHistory = UserSubscription::where('user_id', $user->id)
            ->with(['plan', 'plan.translation'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $transactions = Transaction::where('user_id', $user->id)
            ->with(['plan', 'paymentMethod'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('subscriptions.my-subscription', compact(
            'currentSubscription',
            'subscriptionHistory',
            'transactions'
        ));
    }

    public function cancel(UserSubscription $subscription)
    {
        if ($subscription->user_id !== Auth::id()) {
            abort(403);
        }

        $subscription->update([
            'status' => 'cancelled',
            'end_date' => now(),
        ]);

        return redirect()->route('subscriptions.my-subscription')
            ->with('success', __('messages.subscription_cancelled_successfully'));
    }

    protected function calculatePlanAmount(Plan $plan, string $billingCycle): float
    {
        $amount = 0;
        switch ($billingCycle) {
            case 'monthly':
                $amount = (float) str_replace(',', '', $plan->monthly_price);
                break;
            case 'annual':
                $amount = (float) str_replace(',', '', $plan->annual_price);
                break;
            case 'lifetime':
                $amount = (float) str_replace(',', '', $plan->lifetime_price);
                break;
            case 'validity_days':
                $amount = (float) str_replace(',', '', $plan->lifetime_price);
                break;
            default:
                throw new \InvalidArgumentException('Invalid billing cycle');
        }

        // Round to 2 decimal places to ensure clean amounts
        $amount = round($amount, 2);

        // For Moyasar (SAR currency), ensure amount is compatible with 10-halala increments
        // Round to nearest 0.10 SAR (10 halalas)
        $amount = round($amount * 10) / 10;

        return $amount;
    }

    protected function validatePaymentAmount(float $totalAmount, PaymentMethod $paymentMethod): void
    {
        // Minimum amount validation (1 SAR = 100 halalas)
        if ($totalAmount < 1.0) {
            throw new \Exception('Payment amount must be at least 1.00 SAR');
        }

        // For Moyasar gateway, validate amount format
        if ($paymentMethod->code === 'moyasar') {
            // Convert to halalas and check if it ends with 0
            $amountInHalalas = (int)round($totalAmount * 100);
            $roundedAmount = (int)(round($amountInHalalas / 10) * 10);

            if ($roundedAmount % 10 !== 0) {
                throw new \Exception('Payment amount must be in increments of 0.10 SAR for this payment method');
            }

            if ($roundedAmount < 100) {
                throw new \Exception('Minimum payment amount is 1.00 SAR for this payment method');
            }
        }
    }
}
