@extends('layouts.app')

@section('title', __('subscription_plans.subscription_plans'))

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-green-50" dir="rtl">
        <!-- Hero Section -->
        <div class="gradient-bg text-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="fade-in">
                    <h1 class="text-5xl md:text-6xl font-bold mb-6">
                        {{ __('subscription_plans.choose_perfect_plan') }}
                    </h1>
                    <p class="text-xl md:text-2xl mb-8 text-green-100 max-w-3xl mx-auto">
                        {{ __('subscription_plans.start_journey_management') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-10">
            <!-- Current Subscription Alert -->
            @if($userSubscription)
                <div class="bg-white border border-green-200 rounded-2xl shadow-lg p-6 mb-8 fade-in">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-green-600 rounded-xl flex items-center justify-center ml-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">{{ __('subscription_plans.active_subscription') }}</h3>
                            <p class="text-gray-600">
                                {{ __('subscription_plans.currently_subscribed') }} <strong>{{ $userSubscription->plan->translation->name ?? $userSubscription->plan->name }}</strong>
                                {{ __('subscription_plans.until') }} {{ \Carbon\Carbon::parse($userSubscription->end_date)->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Plans Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                @foreach($plans as $plan)
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 hover:shadow-2xl transition-all duration-300 scale-on-hover fade-in relative overflow-hidden {{ $plan->recommended ? 'border-yellow-400 transform scale-105' : '' }}">
                        @if($plan->recommended)
                            <div class="absolute top-0 left-0 right-0 bg-gradient-to-r from-yellow-400 to-yellow-500 text-yellow-900 text-center py-2 font-bold text-sm">
                                <svg class="w-4 h-4 inline ml-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                {{ __('subscription_plans.most_popular') }}
                            </div>
                        @endif

                        <div class="p-8 {{ $plan->recommended ? 'pt-16' : '' }}">
                            <!-- Plan Name -->
                            <div class="text-center mb-6 border-b-[1px] pb-3">
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">
                                    {{ $plan->translation->name ?? $plan->name }}
                                </h3>
                                <p class="text-gray-600">
                                    {{ $plan->translation->description ?? $plan->description }}
                                </p>
                            </div>

                            <!-- Pricing -->
                            <div class="text-center mb-8">
                                @if($plan->is_free)
                                    <div class="mb-4">
                                        <span class="text-4xl font-bold text-emerald-600">{{ __('subscription_plans.free') }}</span>
                                    </div>
                                @else
                                    <!-- Monthly Price -->
                                    @if($plan->monthly_price ?? '0' > 0)
                                        <div class="mb-4">
                                            <span class="text-4xl font-bold text-gray-900">{{ $plan->monthly_price ?? '0' }}</span>
                                            <span class="text-gray-500 text-lg"> {{ __('subscription_plans.sar') }}/{{ __('subscription_plans.monthly') }}</span>
                                        </div>
                                    @endif

                                    <!-- Annual Price -->
                                    @if($plan->annual_price > 0)
                                        <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
                                            <div class="text-emerald-600 font-semibold">
                                                {{ $plan->annual_price }} {{ __('subscription_plans.sar') }}/{{ __('subscription_plans.annual') }}
                                            </div>
                                            @if($plan->getAnnualSavingsPercentage() > 0)
                                                <div class="text-sm text-green-700">
                                                    {{ __('subscription_plans.save_percentage', ['percentage' => $plan->getAnnualSavingsPercentage()]) }}
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    <!-- Lifetime Price -->
                                    @if($plan->lifetime_price > 0)
                                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
                                            <div class="text-yellow-700 font-semibold">
                                                {{ $plan->lifetime_price }} {{ __('subscription_plans.sar') }}
                                            </div>
{{--                                            <div class="text-sm text-yellow-600">{{ __('subscription_plans.one_time_payment') }}</div>--}}
                                        </div>
                                    @endif
                                @endif
                            </div>

                            <!-- Features -->
                            @php
                                $features = is_array($plan->features) ? $plan->features : json_decode($plan->features, true);
                                $features = is_array($features) ? $features : [];
                            @endphp

                            <div class="mb-8">
                                <h4 class="font-bold text-gray-900 mb-4">{{ __('subscription_plans.features_included') }}</h4>
                                <ul class="space-y-3">
{{--                                    @if($plan->n_docs > 0)--}}
{{--                                        <li class="flex items-center">--}}
{{--                                            <svg class="w-5 h-5 text-emerald-500 ml-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
{{--                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>--}}
{{--                                            </svg>--}}
{{--                                            <span class="text-gray-700">{{ __('subscription_plans.waybills_monthly', ['count' => $plan->n_docs]) }}</span>--}}
{{--                                        </li>--}}
{{--                                    @else--}}
{{--                                        <li class="flex items-center">--}}
{{--                                            <svg class="w-5 h-5 text-emerald-500 ml-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
{{--                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>--}}
{{--                                            </svg>--}}
{{--                                            <span class="text-gray-700">{{ __('subscription_plans.unlimited_waybills') }}</span>--}}
{{--                                        </li>--}}
{{--                                    @endif--}}

                                    @if($plan->max_drivers > 0)
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-emerald-500 ml-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            <span class="text-gray-700">{{ __('subscription_plans.drivers_max', ['count' => $plan->max_drivers]) }}</span>
                                        </li>
                                    @else
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-emerald-500 ml-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            <span class="text-gray-700">{{ __('subscription_plans.unlimited_drivers') }}</span>
                                        </li>
                                    @endif

                                    @if($plan->max_vehicles > 0)
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-emerald-500 ml-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            <span class="text-gray-700">{{ __('subscription_plans.vehicles_max', ['count' => $plan->max_vehicles]) }}</span>
                                        </li>
                                    @else
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-emerald-500 ml-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            <span class="text-gray-700">{{ __('subscription_plans.unlimited_vehicles') }}</span>
                                        </li>
                                    @endif

                                    @foreach($features as $feature)
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-emerald-500 ml-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            <span class="text-gray-700">{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <!-- Action Button -->
                            <div class="text-center">
                                @auth
                                    @if($userSubscription && $userSubscription->plan_id == $plan->id)
                                        <button class="w-full bg-gray-100 text-gray-500 py-3 rounded-xl font-bold text-lg cursor-not-allowed" disabled>
                                            <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            {{ __('subscription_plans.current_plan') }}
                                        </button>
                                    @else
                                        <a href="{{ route('subscriptions.show', $plan) }}"
                                           class="w-full inline-block text-center py-3 rounded-xl font-bold text-lg transition-all duration-300 hover:shadow-lg {{ $plan->recommended ? 'bg-gradient-to-r from-yellow-400 to-yellow-500 text-yellow-900 hover:from-yellow-500 hover:to-yellow-600' : 'bg-gradient-to-r from-emerald-500 to-green-600 text-white hover:from-emerald-600 hover:to-green-700' }}">
                                            @if($plan->is_free)
                                                {{ __('subscription_plans.get_started_free') }}
                                            @else
                                                {{ __('subscription_plans.subscribe_now') }}
                                            @endif
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="w-full inline-block text-center py-3 rounded-xl font-bold text-lg bg-gray-200 text-gray-700 hover:bg-gray-300 transition-colors">
                                        {{ __('subscription_plans.login_to_subscribe') }}
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Features Comparison -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden mb-16 fade-in">
                <div class="bg-gradient-to-r from-emerald-500 to-green-600 text-white p-6">
                    <h2 class="text-2xl font-bold text-center">{{ __('subscription_plans.plan_comparison') }}</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-right text-sm font-bold text-gray-900">{{ __('subscription_plans.feature') }}</th>
                            @foreach($plans as $plan)
                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-900">{{ $plan->translation->name ?? $plan->name }}</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ __('common.price') }}</td>
                            @foreach($plans as $plan)
                                <td class="px-6 py-4 text-center text-sm">
                                    @if($plan->is_free)
                                        <span class="text-emerald-600 font-bold">{{ __('subscription_plans.free') }}</span>
                                    @else
                                        <span class="font-semibold">{{ $plan->lifetime_price ?? '/'  }} {{ __('subscription_plans.sar') }}</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        <tr class="bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ __('subscription_plans.documents_count') }}</td>
                            @foreach($plans as $plan)
                                <td class="px-6 py-4 text-center text-sm">
                                    {{ $plan->n_docs > 0 ? $plan->n_docs : __('subscription_plans.unlimited') }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ __('subscription_plans.drivers_count') }}</td>
                            @foreach($plans as $plan)
                                <td class="px-6 py-4 text-center text-sm">
                                    {{ $plan->max_drivers > 0 ? $plan->max_drivers : __('subscription_plans.unlimited') }}
                                </td>
                            @endforeach
                        </tr>
                        <tr class="bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ __('subscription_plans.vehicles_count') }}</td>
                            @foreach($plans as $plan)
                                <td class="px-6 py-4 text-center text-sm">
                                    {{ $plan->max_vehicles > 0 ? $plan->max_vehicles : __('subscription_plans.unlimited') }}
                                </td>
                            @endforeach
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #065f46 0%, #10b981 50%, #34d399 100%);
        }

        .scale-on-hover {
            transition: transform 0.3s ease;
        }

        .scale-on-hover:hover {
            transform: scale(1.02);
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
            // Intersection Observer for animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, observerOptions);

            // Observe all elements with animation classes
            const animatedElements = document.querySelectorAll('.fade-in');
            animatedElements.forEach((el, index) => {
                el.style.transitionDelay = `${index * 0.1}s`;
                observer.observe(el);
            });
        });
    </script>
@endsection
