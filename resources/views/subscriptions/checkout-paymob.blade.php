@extends('layouts.app')

@section('title', __('subscription_checkout.paymob_payment'))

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
                <!-- Order Summary -->
                <div class="bg-gradient-to-r from-emerald-50 to-green-50 p-6 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">{{ __('subscription_checkout.order_summary') }}</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ __('subscription_checkout.plan') }}:</span>
                                <span class="font-medium">{{ $transaction->plan->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ __('subscription_checkout.billing_cycle') }}:</span>
                                <span class="font-medium">{{ ucfirst($transaction->billing_cycle) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ __('subscription_checkout.amount') }}:</span>
                                <span class="font-medium">{{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}</span>
                            </div>
                        </div>
                        <div class="space-y-3">
                            @if($transaction->fee_amount > 0)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">{{ __('subscription_checkout.processing_fee') }}:</span>
                                    <span class="font-medium">{{ number_format($transaction->fee_amount, 2) }} {{ $transaction->currency }}</span>
                                </div>
                            @endif
                            <div class="border-t border-gray-300 pt-3">
                                <div class="flex justify-between">
                                    <span class="text-lg font-bold text-gray-900">{{ __('subscription_checkout.total') }}:</span>
                                    <span class="text-lg font-bold text-emerald-600">{{ number_format($transaction->total_amount, 2) }} {{ $transaction->currency }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Frame -->
                <div class="p-6">
                    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-inner">
                        <iframe
                            src="{{ $paymentUrl }}"
                            width="100%"
                            height="600"
                            frameborder="0"
                            class="w-full"
                            id="paymob-iframe">
                        </iframe>
                    </div>
                </div>

                <!-- Security Notice -->
                <div class="p-6 bg-blue-50 border-t border-blue-200">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center ml-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-blue-900 mb-2">{{ __('subscription_checkout.secure_encrypted') }}</h3>
                            <p class="text-blue-700">
                                {{ __('subscription_checkout.payment_processed_securely') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Help Section -->
                <div class="p-6 bg-gray-50 text-center border-t border-gray-200">
                    <p class="text-gray-600 mb-4">{{ __('subscription_checkout.having_payment_trouble') }}</p>
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="mailto:support@example.com" class="inline-flex items-center bg-white text-gray-700 px-6 py-3 rounded-xl font-medium hover:shadow-lg transition-all duration-300">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            {{ __('subscription_checkout.contact_support') }}
                        </a>
                        <a href="tel:+966123456789" class="inline-flex items-center bg-emerald-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-emerald-700 transition-all duration-300">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            +966 12 345 6789
                        </a>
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
            transition: all 0.6s ease-out;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>

    <script>
        // Listen for payment completion messages from iframe
        window.addEventListener('message', function(event) {
            if (event.origin !== 'https://ksa.paymob.com') {
                return;
            }

            if (event.data.type === 'payment_success') {
                window.location.href = '{{ route("subscriptions.my-subscription") }}';
            } else if (event.data.type === 'payment_failed') {
                window.location.href = '{{ route("subscriptions.index") }}?error=payment_failed';
            }
        });

        // Auto-resize iframe based on content
        document.getElementById('paymob-iframe').onload = function() {
            this.style.height = this.contentWindow.document.body.scrollHeight + 'px';
        };

        // Animation observer
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
        });
    </script>
@endsection
