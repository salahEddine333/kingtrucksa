@extends('layouts.app')

@section('title', __('subscription_checkout.moyasar_payment'))

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-green-50" dir="rtl">
        <!-- Hero Section -->
        <div class="gradient-bg text-white py-16">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="fade-in">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ __('subscription_checkout.complete_payment') }}</h1>
                    <p class="text-xl text-green-100">{{ __('subscription_checkout.secure_encrypted_payment') }}</p>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
            <div class="bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Order Summary -->
                    <div class="md:col-span-1 bg-gradient-to-b from-emerald-50 to-green-50 p-6 border-b md:border-b-0 md:border-l border-gray-200">
                        <h2 class="text-lg font-bold text-gray-900 mb-6">{{ __('subscription_checkout.order_summary') }}</h2>
                        <div class="space-y-4">
                            <div class="bg-white rounded-lg p-4">
                                <div class="text-sm text-gray-600 mb-1">{{ __('subscription_checkout.plan') }}</div>
                                <div class="font-semibold text-gray-900">{{ $transaction->plan->name }}</div>
                            </div>

                            <div class="bg-white rounded-lg p-4">
                                <div class="text-sm text-gray-600 mb-1">{{ __('subscription_checkout.billing_cycle') }}</div>
                                <div class="font-semibold text-gray-900">{{ ucfirst($transaction->billing_cycle) }}</div>
                            </div>

                            <div class="bg-white rounded-lg p-4">
                                <div class="text-sm text-gray-600 mb-1">{{ __('subscription_checkout.amount') }}</div>
                                <div class="font-semibold text-gray-900">{{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}</div>
                            </div>

                            @if($transaction->fee_amount > 0)
                                <div class="bg-white rounded-lg p-4">
                                    <div class="text-sm text-gray-600 mb-1">{{ __('subscription_checkout.processing_fee') }}</div>
                                    <div class="font-semibold text-gray-900">{{ number_format($transaction->fee_amount, 2) }} {{ $transaction->currency }}</div>
                                </div>
                            @endif

                            <div class="bg-gradient-to-r from-emerald-500 to-green-600 rounded-lg p-4 text-white">
                                <div class="text-sm opacity-90 mb-1">{{ __('subscription_checkout.total') }}</div>
                                <div class="text-2xl font-bold">{{ number_format($transaction->total_amount, 2) }} {{ $transaction->currency }}</div>
                            </div>

                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                    </svg>
                                    <div>
                                        <div class="text-sm font-medium text-blue-900">{{ __('subscription_checkout.secure_payment') }}</div>
                                        <div class="text-xs text-blue-700">{{ __('subscription_checkout.powered_by_moyasar') }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-green-600 mt-0.5 flex-shrink-0 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 111.414 1.414L7.414 8l3.293 3.293a1 1 0 11-1.414 1.414l-4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-green-900">Multiple Payment Methods</div>
                                        <div class="text-xs text-green-700 mt-1">Mada, Cards, Wallets & Local Payments</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Moyasar Hosted Payment Page -->
                    <div class="md:col-span-2 p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-8">{{ __('subscription_checkout.payment_methods') }}</h2>

                        <!-- Loading Indicator -->
                        <div id="loadingIndicator" class="flex items-center justify-center py-12">
                            <svg class="w-8 h-8 animate-spin text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            <span class="ml-3 text-gray-600">Loading payment methods...</span>
                        </div>

                        <!-- Moyasar Payment Form -->
                        <div id="moyasarContainer" style="display: none;">
                            <div class="mysr-form mb-6"></div>

                            <p class="text-center text-sm text-gray-600 mt-6">
                                {{ __('subscription_checkout.by_paying_you_agree') }}
                                <a href="{{ route('terms.policy') }}" target="_blank" class="text-emerald-600 hover:text-emerald-700 font-medium">{{ __('subscription_checkout.terms_and_conditions') }}</a>
                            </p>
                        </div>

                        <!-- Error Message -->
                        <div id="errorContainer" class="hidden bg-red-50 border border-red-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                </svg>
                                <div class="ml-3">
                                    <div id="errorMessage" class="text-sm font-medium text-red-900"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Badges -->
            <div class="mt-8 text-center">
                <div class="inline-flex items-center gap-6">
                    <div class="flex items-center gap-2 text-gray-600">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-sm">{{ __('subscription_checkout.ssl_secure') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #065f46 0%, #10b981 50%, #34d399 100%);
        }

        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeIn 0.6s ease-out forwards;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <!-- Moyasar Payment Form SDK -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/moyasar-payment-form@2.2.0/dist/moyasar.css" />
    <script src="https://cdn.jsdelivr.net/npm/moyasar-payment-form@2.2.0/dist/moyasar.umd.min.js"></script>

    <script>
        const loadingIndicator = document.getElementById('loadingIndicator');
        const moyasarContainer = document.getElementById('moyasarContainer');
        const errorContainer = document.getElementById('errorContainer');
        const errorMessage = document.getElementById('errorMessage');

        console.log({{ intval($transaction->total_amount * 100) }});

        function initializeMoyasar() {
            try {
                if (typeof Moyasar === 'undefined') {
                    throw new Error('Moyasar SDK failed to load. Please refresh the page and try again.');
                }

                {{--const publishableApiKey = '{{ config("payment_gateways.moyasar.publishable_key") ?: config("payment_gateways.moyasar.public_key") }}';--}}
                const publishableApiKey = 'pk_test_YPRhhtm5YxCctjmMdWzvPrY27TL6Yyvy6eyiiwvr';
                if (!publishableApiKey) {
                    throw new Error('Payment gateway is not properly configured. Please contact support.');
                }

                loadingIndicator.style.display = 'none';
                moyasarContainer.style.display = 'block';

                const transactionId = '{{ $transaction->id }}';
                const callbackUrl = '{{ route("subscriptions.payment-callback", ["provider" => "moyasar"]) }}' + '?id=' + transactionId;

                Moyasar.init({
                    element: '.mysr-form',
                    amount: {{ intval($transaction->total_amount * 100) }},
                    currency: '{{ $transaction->currency }}',
                    description: 'Subscription: {{ $transaction->plan->name }}',
                    publishable_api_key: publishableApiKey,
                    callback_url: callbackUrl,
                    supported_networks: ['visa', 'mastercard', 'mada'],
                    methods: ['creditcard'],
                });
            } catch (error) {
                loadingIndicator.style.display = 'none';
                errorMessage.textContent = 'Failed to initialize payment: ' + (error.message || 'Unknown error');
                errorContainer.classList.remove('hidden');
                console.error('Moyasar initialization error:', error);
            }
        }

        if (typeof Moyasar !== 'undefined') {
            initializeMoyasar();
        } else {
            document.addEventListener('DOMContentLoaded', initializeMoyasar);
            setTimeout(initializeMoyasar, 2000);
        }
    </script>
@endsection
