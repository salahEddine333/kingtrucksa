@extends('layouts.admin')

@section('content')
    @php
        $features = is_array($plan->features) ? $plan->features : json_decode($plan->features, true) ?? [];
    @endphp
    <div class="max-w-6xl mx-auto">
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-4 bg-gradient-to-r from-secondary to-green-600">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">{{ __('subscription_plans.show.title') }}</h1>
                        <p class="text-gray-500 mt-1">{{ $plan->translation->name ?? $plan->name }}</p>
                    </div>
                    <div class="flex space-x-3 rtl:space-x-reverse">
                        <a href="{{ route('admin.plans.edit', $plan) }}"
                           class="inline-flex items-center justify-center rounded-md border border-transparent bg-blue-600 hover:bg-blue-700 transition duration-200 px-4 py-2 text-sm font-medium text-white shadow-sm  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto">
                            <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            {{ __('subscription_plans.edit.title') }}
                        </a>
                        <a href="{{ route('admin.plans.index') }}"
                           class="inline-flex items-center justify-center rounded-md border border-transparent bg-gray-600 hover:bg-gray-700 transition duration-200 px-4 py-2 text-sm font-medium text-white shadow-sm  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto">
                            <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            {{ __('subscription_plans.show.back_to_list') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Plan Information -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                {{ __('subscription_plans.show.plan_info_title') }}
                            </h2>

                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                    <span class="text-sm font-medium text-gray-500">{{ __('subscription_plans.show.plan_name') }}</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $plan->translation->name ?? $plan->name }}</span>
                                </div>

                                <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                    <span class="text-sm font-medium text-gray-500">{{ __('subscription_plans.show.slug') }}</span>
                                    <span class="text-sm text-gray-900 font-mono">{{ $plan->slug }}</span>
                                </div>

                                <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                    <span class="text-sm font-medium text-gray-500">{{ __('subscription_plans.index.n_docs') }}</span>
                                    <span class="text-sm text-gray-900">{{ $plan->n_docs }}</span>
                                </div>

                                <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                    <span class="text-sm font-medium text-gray-500">{{ __('subscription_plans.show.type') }}</span>
                                    @if($plan->is_free)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        {{ __('subscription_plans.show.free_plan') }}
                                    </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ __('subscription_plans.show.paid_plan') }}
                                    </span>
                                    @endif
                                </div>

                                <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                    <span class="text-sm font-medium text-gray-500">{{ __('subscription_plans.show.status') }}</span>
                                    @if($plan->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        {{ __('subscription_plans.show.yes') }}
                                    </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        {{ __('subscription_plans.show.no') }}
                                    </span>
                                    @endif
                                </div>

                                <div class="flex justify-between items-center py-3">
                                    <span class="text-sm font-medium text-gray-500">{{ __('subscription_plans.show.recommended_plan') }}</span>
                                    @if($plan->recommended)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        {{ __('subscription_plans.show.yes') }}
                                    </span>
                                    @else
                                        <span class="text-sm text-gray-900">{{ __('subscription_plans.show.no') }}</span>
                                    @endif
                                </div>

                                @if($plan->translation->description)
                                    <div class="pt-4 border-t border-gray-200">
                                        <span class="text-sm font-medium text-gray-500 block mb-2">{{ __('subscription_plans.show.description') }}</span>
                                        <p class="text-sm text-gray-700 bg-white p-3 rounded-lg border">{{ $plan->translation->description }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Pricing Information -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                                {{ __('subscription_plans.show.pricing') }}
                            </h2>

                            <div class="space-y-4">
                                @if($plan->monthly_price)
                                    <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                        <span class="text-sm font-medium text-gray-500">{{ __('subscription_plans.show.monthly_price') }}</span>
                                        <span class="text-sm font-semibold text-gray-900">{{ number_format($plan->monthly_price, 2) }} {{ __('subscription_plans.show.currency') }}</span>
                                    </div>
                                @endif

                                @if($plan->annual_price)
                                    <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                        <span class="text-sm font-medium text-gray-500">{{ __('subscription_plans.show.annual_price') }}</span>
                                        <span class="text-sm font-semibold text-gray-900">{{ number_format($plan->annual_price, 2) }} {{ __('subscription_plans.show.currency') }}</span>
                                    </div>
                                    @if($plan->monthly_price)
                                        <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                            <span class="text-sm font-medium text-gray-500">{{ __('subscription_plans.show.annual_savings') }}</span>
                                            <span class="text-sm font-semibold text-green-600">{{ $plan->getAnnualSavingsPercentage() }}%</span>
                                        </div>
                                    @endif
                                @endif

                                @if($plan->lifetime_price)
                                    <div class="flex justify-between items-center py-3">
                                        <span class="text-sm font-medium text-gray-500">{{ __('subscription_plans.show.lifetime_price') }}</span>
                                        <span class="text-sm font-semibold text-gray-900">{{ number_format($plan->lifetime_price, 2) }} {{ __('subscription_plans.show.currency') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Features and Statistics -->
                    <div class="space-y-6">
                        <!-- Features -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ __('subscription_plans.show.features') }}
                            </h2>

                            @if($features && count($features) > 0)
                                <div class="space-y-2">
                                    @foreach($features as $feature)
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 text-green-500 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            <span class="text-sm text-gray-700">{{ $feature }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500">{{ __('subscription_plans.show.no_features') }}</p>
                            @endif
                        </div>

                        <!-- Statistics -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                {{ __('subscription_plans.show.statistics') }}
                            </h2>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-white p-4 rounded-lg border">
                                    <div class="text-2xl font-bold text-primary">{{ $plan->users->count() }}</div>
                                    <div class="text-sm text-gray-500">{{ __('subscription_plans.show.users') }}</div>
                                </div>
                                <div class="bg-white p-4 rounded-lg border">
                                    <div class="text-2xl font-bold text-secondary">{{ $plan->subscriptions->where('status', 'active')->count() }}</div>
                                    <div class="text-sm text-gray-500">{{ __('subscription_plans.show.active_subscriptions') }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Subscriptions -->
                        @if($plan->subscriptions->count() > 0)
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __('subscription_plans.show.recent_subscriptions') }}</h2>

                                <div class="space-y-3">
                                    @foreach($plan->subscriptions->take(5) as $subscription)
                                        <div class="bg-white p-3 rounded-lg border">
                                            <div class="flex justify-between items-center my-4">
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">{{ $subscription->user->name }}</div>
                                                    <div class="text-xs text-gray-500">{{ $subscription->created_at->format('Y-m-d') }}</div>
                                                </div>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                {{ $subscription->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $subscription->status === 'active' ? __('subscription_plans.show.active') : __('subscription_plans.show.inactive') }}
                                            </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Timestamps -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-500">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            {{ __('subscription_plans.show.created_at') }}: {{ $plan->created_at->format('Y-m-d H:i') }}
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"></path>
                            </svg>
                            {{ __('subscription_plans.show.updated_at') }}: {{ $plan->updated_at->format('Y-m-d H:i') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
