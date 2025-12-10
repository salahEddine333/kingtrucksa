@extends('layouts.app')

@section('title', __('subscription_show.subscribe_to_plan', ['plan' => $plan->name]))

@section('content')
    @php
        $features = is_array($plan->features) ? $plan->features : json_decode($plan->features, true) ?? [];
    @endphp

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-green-50" dir="rtl">
        <!-- Hero Section -->
        <div class="gradient-bg text-white py-16">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="fade-in">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4">
                        {{ $plan->translation->name ?? $plan->name }}
                    </h1>
                    <p class="text-xl text-green-100 max-w-2xl mx-auto">
                        {{ __('subscription_show.plan_description') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
            <!-- Back Button -->
            <div class="mb-6 fade-in">
                <a href="{{ route('subscriptions.index') }}" class="inline-flex items-center bg-white text-gray-700 px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-all duration-300">
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    {{ __('subscription_show.back_to_plans') }}
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden">
                <!-- Plan Features -->
                @if($features)
                    <div class="p-8 border-b border-gray-200">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">{{ __('subscription_show.included_in_plan') }}</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($features as $feature)
                                <div class="flex items-center p-3 bg-green-50 rounded-lg">
                                    <div class="w-8 h-8 bg-gradient-to-r from-emerald-500 to-green-600 rounded-full flex items-center justify-center ml-3">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <span class="text-gray-700 font-medium">{{ $feature }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Subscription Form -->
                <form action="{{ route('subscriptions.checkout', $plan) }}" method="POST" id="subscriptionForm" class="p-8">
                    @csrf

                    <!-- Billing Cycle Selection -->
                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">
                            @if($plan->validity_days && !$plan->annual_price && !$plan->monthly_price)
                                {{ __('subscription_show.validity_period') }}
                            @else
                                {{ __('subscription_show.choose_billing_cycle') }}
                            @endif
                        </h3>
                        @if($plan->validity_days && !$plan->annual_price && !$plan->monthly_price)
                            <div class="billing-option mb-4 p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-emerald-500 transition-all duration-300">
                                <label class="flex items-center justify-between cursor-pointer">
                                    <div class="flex items-center">
                                        <input class="form-radio text-emerald-600 ml-4" type="radio" name="billing_cycle"
                                               id="validity_days" value="validity_days" data-price="{{ floatval(str_replace(',', '', $plan->lifetime_price)) }}" required>
                                        <div>
                                            <div class="font-bold text-gray-900">{{ $plan->validity_days }} {{ __('subscription_show.days_access') }}</div>
                                            <div class="text-sm text-gray-600">{{ __('subscription_show.valid_for_specified_days') }}</div>
                                            <span class="inline-block bg-yellow-200 text-yellow-800 px-2 py-1 rounded-full text-xs mt-1">
                                                {{ __('subscription_show.best_value') }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-left">
                                        <div class="text-2xl font-bold text-emerald-600">{{ number_format(str_replace(',', '', $plan->lifetime_price)) }}</div>
                                        <div class="text-sm text-gray-500">{{ __('subscription_show.sar') }}</div>
                                    </div>
                                </label>
                            </div>
                        @endif

                        @if($plan->monthly_price > 0)
                            <div class="billing-option mb-4 p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-emerald-500 transition-all duration-300">
                                <label class="flex items-center justify-between cursor-pointer">
                                    <div class="flex items-center">
                                        <input class="form-radio text-emerald-600 ml-4" type="radio" name="billing_cycle"
                                               id="monthly" value="monthly" data-price="{{ str_replace(',', '', $plan->monthly_price) }}" required>
                                        <div>
                                            <div class="font-bold text-gray-900">{{ __('subscription_show.monthly') }}</div>
                                            <div class="text-sm text-gray-600">{{ __('subscription_show.charged_monthly') }}</div>
                                        </div>
                                    </div>
                                    <div class="text-left">
                                        <div class="text-2xl font-bold text-emerald-600">{{ number_format(str_replace(',', '', $plan->monthly_price)) }}</div>
                                        <div class="text-sm text-gray-500">{{ __('subscription_show.sar_month') }}</div>
                                    </div>
                                </label>
                            </div>

                        @endif

                        @if($plan->annual_price > 0)
                            <div class="billing-option mb-4 p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-emerald-500 transition-all duration-300">
                                <label class="flex items-center justify-between cursor-pointer">
                                    <div class="flex items-center">
                                        <input class="form-radio text-emerald-600 ml-4" type="radio" name="billing_cycle"
                                               id="annual" value="annual" data-price="{{ str_replace(',', '', $plan->annual_price) }}">
                                        <div>
                                            <div class="font-bold text-gray-900">{{ __('subscription_show.annually') }}</div>
                                            <div class="text-sm text-gray-600">{{ __('subscription_show.charged_annually') }}</div>
                                            @if($plan->getAnnualSavingsPercentage() > 0)
                                                <span class="inline-block bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs mt-1">
                                                    {{ __('subscription_show.save_percentage', ['percentage' => $plan->getAnnualSavingsPercentage()]) }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-left">
                                        <div class="text-2xl font-bold text-green-600">{{ number_format(str_replace(',', '', $plan->annual_price)) }}</div>
                                        <div class="text-sm text-gray-500">{{ __('subscription_show.sar_year') }}</div>
                                        <div class="text-xs text-gray-400">{{ number_format($plan->getAnnualPricePerMonth()) }} {{ __('subscription_show.sar_per_month') }}</div>
                                    </div>
                                </label>
                            </div>
                        @endif
                    </div>

                    <!-- Payment Methods -->
                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">{{ __('subscription_show.payment_method') }}</h3>

                        @foreach($paymentMethods as $method)
                            <div class="payment-method mb-4 p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-emerald-500 transition-all duration-300">
                                <label class="flex items-center cursor-pointer">
                                    <input class="form-radio text-emerald-600 ml-4" type="radio" name="payment_method_id"
                                           id="payment_{{ $method->id }}" value="{{ $method->id }}"
                                           data-fee-percentage="{{ $method->fee_percentage }}"
                                           data-fee-fixed="{{ $method->fee_fixed }}" required>

                                    @if($method->icon)
                                        <img src="{{ asset($method->icon) }}" alt="{{ $method->name }}"
                                             class="w-12 h-12 object-contain rounded-lg ml-4">
                                    @else
                                        <div class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-green-600 rounded-lg flex items-center justify-center ml-4">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                            </svg>
                                        </div>
                                    @endif

                                    <div>
                                        <div class="font-bold text-gray-900">{{ $method->translation->name ?? $method->name }}</div>
                                        <div class="text-sm text-gray-600">{{ $method->translation->description ?? $method->description }}</div>
                                        @if($method->fee_percentage > 0 || $method->fee_fixed > 0)
                                            <div class="text-xs text-yellow-600 mt-1">
                                                {{ __('subscription_show.additional_processing_fees') }}
                                            </div>
                                        @endif
                                    </div>
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <!-- Order Summary -->
                    <div class="bg-gradient-to-br from-gray-50 to-green-50 rounded-xl p-6 mb-8">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('subscription_show.order_summary') }}</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ __('subscription_show.plan') }}:</span>
                                <span class="font-medium" id="plan-name">{{ $plan->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">
                                    @if($plan->validity_days && !$plan->annual_price && !$plan->monthly_price)
                                        {{ __('subscription_show.validity_period') }}:
                                    @else
                                        {{ __('subscription_show.billing_cycle') }}:
                                    @endif
                                </span>
                                <span class="font-medium" id="billing-cycle">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ __('subscription_show.subtotal') }}:</span>
                                <span class="font-medium" id="subtotal">0.00 {{ __('subscription_show.sar') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ __('subscription_show.processing_fee') }}:</span>
                                <span class="font-medium" id="processing-fee">0.00 {{ __('subscription_show.sar') }}</span>
                            </div>
                            <div class="border-t border-gray-300 pt-3">
                                <div class="flex justify-between">
                                    <span class="text-lg font-bold text-gray-900">{{ __('subscription_show.total') }}:</span>
                                    <span class="text-lg font-bold text-emerald-600" id="total-amount">0.00 {{ __('subscription_show.sar') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="mb-8">
                        <label class="flex items-start cursor-pointer">
                            <input class="form-checkbox text-emerald-600 mt-1 ml-3" type="checkbox" id="terms" required>
                            <span class="text-sm text-gray-600">
                                {{ __('subscription_show.agree_to') }}
                                <a href="{{ route('terms.policy') }}" target="_blank" class="text-emerald-600 hover:text-emerald-700 font-medium">{{ __('subscription_show.terms_and_conditions') }}</a>
                                {{ __('subscription_show.and') }}
                                <a href="{{ route('terms.policy') }}" target="_blank" class="text-emerald-600 hover:text-emerald-700 font-medium">{{ __('subscription_show.privacy_policy') }}</a>
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center">
                        <button type="submit" class="w-full bg-gradient-to-r from-emerald-500 to-green-600 text-white py-4 rounded-xl font-bold text-lg hover:from-emerald-600 hover:to-green-700 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed" id="subscribeBtn" disabled>
                            <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                            {{ __('subscription_show.subscribe_now') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #065f46 0%, #10b981 50%, #34d399 100%);
        }

        .billing-option:has(input[type="radio"]:checked) {
            border-color: #10b981 !important;
            background-color: rgba(16, 185, 129, 0.05);
        }

        .payment-method:has(input[type="radio"]:checked) {
            border-color: #10b981 !important;
            background-color: rgba(16, 185, 129, 0.05);
        }

        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease-out;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('subscriptionForm');
            const billingCycleInputs = document.querySelectorAll('input[name="billing_cycle"]');
            const paymentMethodInputs = document.querySelectorAll('input[name="payment_method_id"]');
            const termsCheckbox = document.getElementById('terms');
            const subscribeBtn = document.getElementById('subscribeBtn');

            // Elements for order summary
            const billingCycleSpan = document.getElementById('billing-cycle');
            const subtotalSpan = document.getElementById('subtotal');
            const processingFeeSpan = document.getElementById('processing-fee');
            const totalAmountSpan = document.getElementById('total-amount');

            function updateOrderSummary() {
                const selectedBillingCycle = document.querySelector('input[name="billing_cycle"]:checked');
                const selectedPaymentMethod = document.querySelector('input[name="payment_method_id"]:checked');

                if (!selectedBillingCycle) return;

                const price = parseFloat(selectedBillingCycle.dataset.price);
                const billingCycle = selectedBillingCycle.value;

                // Update billing cycle
                const cycleNames = {
                    'monthly': '{{ __("subscription_show.monthly") }}',
                    'annual': '{{ __("subscription_show.annually") }}',
                    'lifetime': '{{ __("subscription_show.lifetime") }}'
                };

                @if($plan->validity_days && !$plan->annual_price && !$plan->monthly_price)
                    billingCycleSpan.textContent = '{{ $plan->validity_days }} {{ __("subscription_show.days_access") }}';
                @else
                    billingCycleSpan.textContent = cycleNames[billingCycle] || billingCycle;
                @endif

                // Update subtotal
                subtotalSpan.textContent = price.toFixed(2) + ' {{ __("subscription_show.sar") }}';

                // Calculate processing fee
                let processingFee = 0;
                if (selectedPaymentMethod) {
                    const feePercentage = parseFloat(selectedPaymentMethod.dataset.feePercentage) || 0;
                    const feeFixed = parseFloat(selectedPaymentMethod.dataset.feeFixed) || 0;
                    processingFee = (price * feePercentage / 100) + feeFixed;
                }

                processingFeeSpan.textContent = processingFee.toFixed(2) + ' {{ __("subscription_show.sar") }}';

                // Update total
                const total = price + processingFee;
                totalAmountSpan.textContent = total.toFixed(2) + ' {{ __("subscription_show.sar") }}';
            }

            function checkFormValidity() {
                const billingCycleSelected = document.querySelector('input[name="billing_cycle"]:checked');
                const paymentMethodSelected = document.querySelector('input[name="payment_method_id"]:checked');
                const termsAccepted = termsCheckbox.checked;

                subscribeBtn.disabled = !(billingCycleSelected && paymentMethodSelected && termsAccepted);
            }

            // Event listeners
            billingCycleInputs.forEach(input => {
                input.addEventListener('change', function() {
                    updateOrderSummary();
                    checkFormValidity();
                });
            });

            paymentMethodInputs.forEach(input => {
                input.addEventListener('change', function() {
                    updateOrderSummary();
                    checkFormValidity();
                });
            });

            termsCheckbox.addEventListener('change', checkFormValidity);

            // Form submission
            form.addEventListener('submit', function(e) {
                if (subscribeBtn.disabled) {
                    e.preventDefault();
                    return false;
                }

                // Show loading state
                subscribeBtn.innerHTML = '<svg class="w-5 h-5 inline ml-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>{{ __("common.processing") }}...';
                subscribeBtn.disabled = true;
            });

            // Animation observer
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

            // Initial check
            checkFormValidity();
        });
    </script>
@endsection
