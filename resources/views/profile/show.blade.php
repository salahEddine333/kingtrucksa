@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center">
                        @if(auth()->user()->profile && auth()->user()->profile->avatar)
                            <img src="{{ Storage::url(auth()->user()->profile->avatar) }}" alt="{{ __('profile.profile_picture') }}"
                                 class="w-20 h-20 rounded-full object-cover bg-white shadow-lg {{ app()->getLocale() == 'ar' ? 'ml-6' : 'mr-6' }}">
                        @else
                            <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center {{ app()->getLocale() == 'ar' ? 'ml-6' : 'mr-6' }}">
                                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <h1 class="text-3xl font-bold text-white mb-1">{{ __('profile.profile_title') }}</h1>
                            <p class="text-indigo-100">{{ __('profile.profile_view_manage') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('profile.edit') }}"
                       class="inline-flex items-center px-6 py-3 bg-white text-indigo-600 font-semibold rounded-xl hover:bg-indigo-50 transition-all duration-200 shadow-lg mt-4 sm:mt-0">
                        <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        {{ __('profile.edit_profile_btn') }}
                    </a>
                </div>
            </div>

            <!-- Content -->
            <div class="p-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Personal Information -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                {{ __('profile.personal_information') }}
                            </h3>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('profile.full_name') }}</label>
                                    <p class="text-lg font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('common.email') }}</label>
                                    <p class="text-sm text-gray-900">{{ auth()->user()->email }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('profile.phone_number') }}</label>
                                    <p class="text-sm text-gray-900">{{ auth()->user()->phone ?? __('profile.not_provided') }}</p>
                                </div>

                                @if(auth()->user()->identity_number)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('profile.identity_version') }}</label>
                                        <p class="text-sm text-gray-900">{{ auth()->user()->identity_number }} / {{ auth()->user()->version_number }}</p>
                                    </div>
                                @endif

                                @if(auth()->user()->user_type === 'company' && auth()->user()->company_name)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('auth.company_name') }}</label>
                                        <p class="text-sm text-gray-900">{{ auth()->user()->company_name }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Address Information -->
                        @if(auth()->user()->profile)
                            <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                    <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    {{ __('profile.address_information') }}
                                </h3>

                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('profile.address') }}</label>
                                        <p class="text-sm text-gray-900">{{ auth()->user()->profile->address ?? __('profile.not_provided') }}</p>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('profile.city') }}</label>
                                            <p class="text-sm text-gray-900">{{ auth()->user()->profile->city ?? __('profile.not_provided') }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('profile.country') }}</label>
                                            <p class="text-sm text-gray-900">{{ auth()->user()->profile->country ?? __('profile.not_provided') }}</p>
                                        </div>
                                    </div>

                                    @if(auth()->user()->profile->bio)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('profile.bio') }}</label>
                                            <p class="text-sm text-gray-900 bg-white p-3 rounded-lg border">{{ auth()->user()->profile->bio }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Document Usage Information -->
                    <div class="space-y-6">
                        @if($documentUsage['active'])
                            <div class="bg-white rounded-xl p-6 border border-blue-200">
                                <h3 class="text-lg font-semibold text-blue-900 mb-6 flex items-center">
                                    <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    {{ __('messages.document_usage') }}
                                </h3>

                                <div class="space-y-4">
                                    <div>
                                        <p class="text-sm font-medium text-gray-600 mb-1">{{ __('profile.current_plan') }}: <span class="font-semibold text-gray-900">{{ $documentUsage['plan_name'] }}</span></p>
                                    </div>

                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-sm font-medium text-gray-700">{{ __('messages.documents_used') }}: <span class="font-bold">{{ $documentUsage['documents_used'] }}</span> / {{ $documentUsage['documents_total'] }}</span>
                                        <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $documentUsage['usage_percentage'] >= 75 ? 'bg-red-100 text-red-800' : ($documentUsage['usage_percentage'] >= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                            {{ round($documentUsage['usage_percentage']) }}%
                                        </span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div class="h-3 rounded-full transition-all duration-500 {{ $documentUsage['usage_percentage'] >= 75 ? 'bg-red-500' : ($documentUsage['usage_percentage'] >= 50 ? 'bg-yellow-500' : 'bg-green-500') }}" style="width: {{ min($documentUsage['usage_percentage'], 100) }}%"></div>
                                    </div>

                                    <div class="grid grid-cols-3 gap-4 pt-4">
                                        <div class="bg-blue-50 rounded-lg p-3 text-center">
                                            <div class="text-xl font-bold text-blue-600">{{ $documentUsage['documents_total'] - $documentUsage['documents_used'] }}</div>
                                            <div class="text-xs text-gray-600 font-medium">{{ __('messages.remaining') }}</div>
                                        </div>
                                        <div class="bg-indigo-50 rounded-lg p-3 text-center">
                                            <div class="text-xl font-bold text-indigo-600">{{ $documentUsage['documents_used'] }}</div>
                                            <div class="text-xs text-gray-600 font-medium">{{ __('messages.used') }}</div>
                                        </div>
                                        <div class="bg-green-50 rounded-lg p-3 text-center">
                                            <div class="text-xl font-bold text-green-600">{{ $documentUsage['days_remaining'] ?? 'N/A' }}</div>
                                            <div class="text-xs text-gray-600 font-medium">{{ __('messages.days_left') }}</div>
                                        </div>
                                    </div>

                                    @if($documentUsage['documents_remaining'] <= 0)
                                        <div class="bg-red-50 border border-red-200 rounded-lg p-3 mt-4">
                                            <p class="text-sm font-medium text-red-800">{{ __('messages.document_limit_reached') }}</p>
                                        </div>
                                    @elseif($documentUsage['documents_remaining'] <= 3)
                                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mt-4">
                                            <p class="text-sm font-medium text-yellow-800">{{ __('messages.low_document_quota', ['remaining' => $documentUsage['documents_remaining']]) }}</p>
                                        </div>
                                    @endif

                                    @if(!$documentUsage['is_expired'])
                                        <div class="pt-4">
                                            <a href="{{ route('subscriptions.index') }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition duration-200 text-sm">
                                                <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                                </svg>
                                                {{ __('messages.upgrade_plan') }}
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Current Plan Information -->
                        @if(auth()->user()->plan)
                            <div class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-xl p-6 border border-purple-200">
                                <h3 class="text-lg font-semibold text-purple-900 mb-6 flex items-center">
                                    <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                    {{ __('profile.current_plan') }}
                                </h3>

                                <div class="space-y-4">
                                    <div class="flex justify-between items-center py-2 border-b border-purple-200">
                                        <span class="text-sm font-medium text-gray-600">{{ __('subscription_plans.plan') }}</span>
                                        <span class="text-lg font-bold text-purple-900">{{ auth()->user()->plan->name }}</span>
                                    </div>

                                    @if(auth()->user()->plan->monthly_price > 0)
                                        <div class="flex justify-between items-center py-2 border-b border-purple-200">
                                            <span class="text-sm font-medium text-gray-600">{{ __('subscription_plans.monthly_price') }}</span>
                                            <span class="text-sm font-semibold text-gray-900">{{ number_format(auth()->user()->plan->monthly_price, 2) }} {{ __('subscription_plans.sar') }}/{{ __('profile.month') }}</span>
                                        </div>
                                    @else
                                        <div class="flex justify-between items-center py-2 border-b border-purple-200">
                                            <span class="text-sm font-medium text-gray-600">{{ __('common.type') }}</span>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            {{ __('profile.free') }}
                                        </span>
                                        </div>
                                    @endif

                                    @if(auth()->user()->plan->features)
                                        <div class="pt-4 border-t border-purple-200">
                                            <label class="block text-sm font-medium text-gray-600 mb-3">{{ __('profile.plan_features') }}</label>
                                            <div class="space-y-2">
                                                @foreach(json_decode(auth()->user()->plan->features, true) ?? [] as $feature)
                                                    <div class="flex items-center">
                                                        <svg class="w-4 h-4 text-green-600 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                        <span class="text-sm text-gray-700">{{ $feature }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Account Information -->
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ __('admin.account_information') }}
                            </h3>

                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                                    <span class="text-sm font-medium text-gray-600">{{ __('auth.user_type') }}</span>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                    {{ auth()->user()->user_type === 'company' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                    {{ auth()->user()->user_type === 'company' ? __('auth.company') : __('auth.individual') }}
                                </span>
                                </div>

                                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                                    <span class="text-sm font-medium text-gray-600">{{ __('admin.member_since') }}</span>
                                    <span class="text-sm text-gray-900">{{ auth()->user()->created_at->format('M j, Y') }}</span>
                                </div>

                                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                                    <span class="text-sm font-medium text-gray-600">{{ __('admin.phone_verified') }}</span>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                    {{ auth()->user()->phone_verified_at ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ auth()->user()->phone_verified_at ? __('admin.verified') : __('admin.not_verified') }}
                                </span>
                                </div>

                                <div class="flex justify-between items-center py-2">
                                    <span class="text-sm font-medium text-gray-600">{{ __('admin.last_updated') }}</span>
                                    <span class="text-sm text-gray-900">{{ auth()->user()->updated_at->format('M j, Y g:i A') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
