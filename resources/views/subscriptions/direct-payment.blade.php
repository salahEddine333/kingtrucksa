@extends('layouts.app')

@section('title', __('subscription_checkout.direct_payment_confirmation'))

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-green-50" dir="rtl">
        <!-- Hero Section -->
        <div class="gradient-bg text-white py-16">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="fade-in">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ __('subscription_checkout.direct_payment_confirmation') }}</h1>
                    <p class="text-xl text-green-100">{{ __('subscription_checkout.complete_payment_bank_transfer') }}</p>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
            <div class="bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden">
                <!-- Order Details -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-6 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">{{ __('subscription_checkout.order_details') }}</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ __('subscription_checkout.order_number') }}:</span>
                                <span class="font-mono font-medium">{{ $transaction->order_id }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ __('subscription_checkout.plan') }}:</span>
                                <span class="font-medium">{{ $plan->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ __('subscription_checkout.billing_cycle') }}:</span>
                                <span class="font-medium">{{ ucfirst($transaction->billing_cycle) }}</span>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ __('subscription_checkout.amount') }}:</span>
                                <span class="font-medium">{{ number_format($transaction->total_amount, 2) }} {{ __('subscription_checkout.sar') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ __('common.date') }}:</span>
                                <span class="font-medium">{{ $transaction->created_at->format('d M Y H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Instructions -->
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('subscription_checkout.payment_instructions') }}</h3>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">
                        <ol class="space-y-2 text-gray-700">
                            <li class="flex items-start">
                                <span class="w-6 h-6 bg-yellow-400 text-yellow-900 rounded-full flex items-center justify-center text-sm font-bold ml-3 mt-0.5">1</span>
                                {{ __('subscription_checkout.transfer_exact_amount') }}
                            </li>
                            <li class="flex items-start">
                                <span class="w-6 h-6 bg-yellow-400 text-yellow-900 rounded-full flex items-center justify-center text-sm font-bold ml-3 mt-0.5">2</span>
                                {{ __('subscription_checkout.use_order_number_reference') }}
                            </li>
                            <li class="flex items-start">
                                <span class="w-6 h-6 bg-yellow-400 text-yellow-900 rounded-full flex items-center justify-center text-sm font-bold ml-3 mt-0.5">3</span>
                                {{ __('subscription_checkout.fill_confirmation_form') }}
                            </li>
                            <li class="flex items-start">
                                <span class="w-6 h-6 bg-yellow-400 text-yellow-900 rounded-full flex items-center justify-center text-sm font-bold ml-3 mt-0.5">4</span>
                                {{ __('subscription_checkout.payment_verified_24h') }}
                            </li>
                        </ol>
                    </div>
                </div>

                <!-- Bank Details -->
                <form action="{{ route('subscriptions.confirm-direct-payment', $transaction) }}" method="POST" class="p-6">
                    @csrf

                    <h3 class="text-lg font-bold text-gray-900 mb-6">{{ __('subscription_checkout.payment_confirmation') }}</h3>

                    <div class="mb-6">
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('subscription_checkout.additional_notes') }}
                        </label>
                        <textarea class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('notes') border-red-500 @enderror"
                                  id="notes"
                                  name="notes"
                                  rows="3"
                                  placeholder="{{ __('subscription_checkout.additional_notes_about_transfer') }}">{{ old('notes') }}</textarea>
                        @error('notes')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-yellow-600 mt-0.5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <p class="text-sm text-yellow-800">
                                {{ __('subscription_checkout.ensure_exact_amount') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('subscriptions.index') }}"
                           class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-medium text-center hover:bg-gray-200 transition-colors">
                            {{ __('subscription_checkout.cancel') }}
                        </a>
                        <button type="submit"
                                class="flex-1 bg-gradient-to-r from-emerald-500 to-green-600 text-white py-3 rounded-xl font-bold hover:from-emerald-600 hover:to-green-700 transition-all duration-300">
                            <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            {{ __('subscription_checkout.confirm_payment') }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Help Section -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 mt-8 p-6 text-center">
                <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('subscription_checkout.need_help') }}</h3>
                <p class="text-gray-600 mb-4">{{ __('subscription_checkout.support_team_available') }}</p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="tel:+966123456789" class="inline-flex items-center bg-emerald-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-emerald-700 transition-all duration-300">
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        +966 12 345 6789
                    </a>
                    <a href="mailto:support@example.com" class="inline-flex items-center bg-white text-gray-700 border border-gray-300 px-6 py-3 rounded-xl font-medium hover:shadow-lg transition-all duration-300">
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        support@example.com
                    </a>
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
