@extends('layouts.app')

@section('title', __('subscription_management.my_subscription'))

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-green-50" dir="rtl">
        <!-- Hero Section -->
        <div class="gradient-bg text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
                <div class="flex justify-between items-center">
                    <div class="fade-in">
                        <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ __('subscription_management.my_subscription') }}</h1>
                        <p class="text-xl text-green-100">{{ __('subscription_management.manage_subscription_transactions') }}</p>
                    </div>
                    <div class="fade-in">
                        <a href="{{ route('subscriptions.index') }}" class="bg-white text-emerald-600 px-6 py-3 rounded-xl font-bold hover:shadow-lg transition-all duration-300">
                            <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            {{ __('subscription_management.upgrade_plan') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
            <!-- Current Subscription -->
            @if($currentSubscription)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8 mb-8 fade-in">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-green-600 rounded-2xl flex items-center justify-center ml-4">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">{{ __('subscription_management.active_subscription') }}</h2>
                                <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">{{ __('subscription_management.active') }}</span>
                            </div>
                        </div>

                        <div class="relative">
                            <button class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition-colors" onclick="toggleDropdown()">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                </svg>
                            </button>
                            <div id="actionDropdown" class="hidden absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-10">
                                <a href="{{ route('subscriptions.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-t-lg">{{ __('subscription_management.upgrade_plan') }}</a>
                                @if($currentSubscription->billing_cycle !== 'lifetime')
                                    <a href="#" onclick="confirmCancellation({{ $currentSubscription->id }})" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-b-lg">{{ __('subscription_management.cancel_subscription') }}</a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-gradient-to-br from-emerald-50 to-green-50 p-6 rounded-xl">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $currentSubscription->plan->translation->name ?? $currentSubscription->plan->name }}</h3>
                            <p class="text-gray-600 mb-4">{{ $currentSubscription->plan->translation->description ?? $currentSubscription->plan->description }}</p>
                            <div class="text-2xl font-bold text-emerald-600">{{ number_format($currentSubscription->amount_paid, 2) }} {{ __('subscription_management.sar') }}</div>
                            <div class="text-sm text-gray-500">{{ ucfirst($currentSubscription->billing_cycle) }}</div>
                        </div>

                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-6 rounded-xl">
                            <h4 class="font-bold text-gray-900 mb-2">{{ __('subscription_management.start_date') }}</h4>
                            <div class="text-lg font-semibold text-blue-600">{{ \Carbon\Carbon::parse($currentSubscription->start_date)->format('d M Y') }}</div>
                        </div>

                        <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-6 rounded-xl">
                            <h4 class="font-bold text-gray-900 mb-2">
                                {{ __('subscription_management.end_date') }}
                            </h4>
                            <div class="text-lg font-semibold text-purple-600">
                                <div class="text-lg font-semibold text-blue-600">{{ \Carbon\Carbon::parse($currentSubscription->end_date)->format('d M Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8 mb-8 fade-in">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ __('subscription_management.no_active_subscription') }}</h2>
                        <p class="text-gray-600 mb-6">{{ __('subscription_management.no_subscription_currently') }}</p>
                        <a href="{{ route('subscriptions.index') }}" class="bg-gradient-to-r from-emerald-500 to-green-600 text-white px-8 py-3 rounded-xl font-bold hover:from-emerald-600 hover:to-green-700 transition-all duration-300">
                            {{ __('subscription_management.view_plans') }}
                        </a>
                    </div>
                </div>
            @endif

            <!-- Tabs -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden fade-in">
                <div class="border-b border-gray-200">
                    <nav class="flex">
                        <button class="tab-button active px-6 py-4 text-sm font-medium border-b-2 border-emerald-500 text-emerald-600" onclick="switchTab('history')">
                            {{ __('subscription_management.subscription_history') }}
                        </button>
                        <button class="tab-button px-6 py-4 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700" onclick="switchTab('transactions')">
                            {{ __('subscription_management.financial_transactions') }}
                        </button>
                    </nav>
                </div>

                <!-- Subscription History Tab -->
                <div id="history-tab" class="tab-content p-6">
                    @if($subscriptionHistory->count() > 0)
                        <div class="space-y-4">
                            @foreach($subscriptionHistory as $subscription)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-green-600 rounded-xl flex items-center justify-center ml-4">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-gray-900">{{ $subscription->plan ? $subscription->plan->translation->name ?? $subscription->plan->name : '/' }}</h3>
                                            <p class="text-sm text-gray-600">
                                                {{ \Carbon\Carbon::parse($subscription->start_date)->format('d M Y') }} -
                                                @if($subscription->billing_cycle === 'lifetime')
                                                    {{ __('subscription_management.lifetime') }}
                                                @else
                                                    {{ \Carbon\Carbon::parse($subscription->end_date)->format('d M Y') }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-left">
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium
                                            {{ $subscription->status === 'active' ? 'bg-green-100 text-green-800' :
                                               ($subscription->status === 'expired' ? 'bg-gray-100 text-gray-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ strtoupper($subscription->status) }}
                                        </span>
                                        <div class="text-sm text-gray-600 mt-1">{{ number_format($subscription->amount_paid, 2) }} {{ __('subscription_management.sar') }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $subscriptionHistory->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('subscription_management.no_subscription_history') }}</h3>
                            <p class="text-gray-500">{{ __('subscription_management.no_previous_subscriptions') }}</p>
                        </div>
                    @endif
                </div>

                <!-- Transactions Tab -->
                <div id="transactions-tab" class="tab-content p-6 hidden">
                    @if($transactions->count() > 0)
                        <div class="space-y-4">
                            @foreach($transactions as $transaction)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center ml-4">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-gray-900">{{ $transaction->order_id }}</h3>
                                            <p class="text-sm text-gray-600">{{ $transaction->created_at->format('d M Y H:i') }}</p>
                                            <p class="text-xs text-gray-500">{{ $transaction->plan->translation->name ?? $transaction->plan->name ?? 'N/A' }} - {{ $transaction->paymentMethod->name ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                    <div class="text-left">
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium
                                            {{ $transaction->status === 'completed' ? 'bg-green-100 text-green-800' :
                                               ($transaction->status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ strtoupper($transaction->status) }}
                                        </span>
                                        <div class="font-bold text-gray-900 mt-1">{{ number_format($transaction->total_amount, 2) }} {{ __('subscription_management.sar') }}</div>
                                        @if($transaction->status === 'processing')
                                            <div class="text-xs text-gray-500">{{ __('subscription_management.awaiting_verification') }}</div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $transactions->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('subscription_management.no_financial_transactions') }}</h3>
                            <p class="text-gray-500">{{ __('subscription_management.no_financial_transactions_made') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Cancellation Modal -->
    <div id="cancellationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center ml-4">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">{{ __('subscription_management.cancel_subscription') }}</h3>
                </div>
                <p class="text-gray-600 mb-4">{{ __('subscription_management.confirm_cancel_subscription') }}</p>
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-yellow-600 mt-0.5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        <p class="text-sm text-yellow-800">{{ __('subscription_management.cancel_immediately_lose_access') }}</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button onclick="closeCancellationModal()" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-medium hover:bg-gray-200 transition-colors">
                        {{ __('subscription_management.keep_subscription') }}
                    </button>
                    <form id="cancellationForm" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 text-white py-3 rounded-xl font-medium hover:bg-red-700 transition-colors">
                            {{ __('subscription_management.cancel_subscription') }}
                        </button>
                    </form>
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

        .tab-button.active {
            color: #10b981;
            border-color: #10b981;
        }
    </style>

    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('actionDropdown');
            dropdown.classList.toggle('hidden');
        }

        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });

            // Remove active class from all buttons
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active', 'text-emerald-600', 'border-emerald-500');
                button.classList.add('text-gray-500', 'border-transparent');
            });

            // Show selected tab
            document.getElementById(tabName + '-tab').classList.remove('hidden');

            // Add active class to selected button
            event.target.classList.add('active', 'text-emerald-600', 'border-emerald-500');
            event.target.classList.remove('text-gray-500', 'border-transparent');
        }

        function confirmCancellation(subscriptionId) {
            const form = document.getElementById('cancellationForm');
            form.action = `/subscriptions/${subscriptionId}/cancel`;
            document.getElementById('cancellationModal').classList.remove('hidden');
            document.getElementById('cancellationModal').classList.add('flex');
        }

        function closeCancellationModal() {
            document.getElementById('cancellationModal').classList.add('hidden');
            document.getElementById('cancellationModal').classList.remove('flex');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('actionDropdown');
            const button = event.target.closest('button');

            if (!button || !button.onclick) {
                dropdown.classList.add('hidden');
            }
        });

        // Animation observer
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.fade-in').forEach((el, index) => {
                el.style.transitionDelay = `${index * 0.1}s`;
                observer.observe(el);
            });
        });
    </script>
@endsection
