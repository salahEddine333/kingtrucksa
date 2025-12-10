@extends('layouts.admin')

@section('content')
    @php
        $features = is_array($user->plan->features) ? $user->plan->features : json_decode($user->plan->features, true) ?? [];
    @endphp
    <div class="px-4 sm:px-6 lg:px-2 max-w-5xl mx-auto">
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ __('admin.user_details') }}</h1>
                <p class="text-gray-600">{{ __('admin.view_user_profile') }}</p>
            </div>
            <div class="flex space-x-3 rtl:space-x-reverse">
                <a href="{{ route('admin.users.edit', $user) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    {{ __('admin.edit_user') }}
                </a>
                <a href="{{ route('admin.users.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                    {{ __('admin.back_to_users') }}
                </a>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Profile Picture & Basic Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="text-center">
                    @if($user->profile && $user->profile->avatar)
                        <img src="{{ Storage::url($user->profile->avatar) }}" alt="{{ __('profile.profile_picture') }}"
                             class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    @else
                        <div class="w-24 h-24 bg-gray-200 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    @endif
                    <h2 class="text-xl font-bold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-gray-600">{{ $user->company_name }}</p>
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full mt-2
                    {{ $user->user_type === 'individual' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                    {{ ucfirst($user->user_type) }}
                </span>
                </div>
            </div>

            <!-- Personal Information -->
            <div class="md:col-span-2 bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-6">{{ __('admin.personal_information') }}</h3>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.full_name') }}</label>
                        <p class="text-gray-900">{{ $user->name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.company_name') }}</label>
                        <p class="text-gray-900">{{ $user->company_name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.identity_number') }}</label>
                        <p class="text-gray-900">{{ $user->identity_number }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.version') }}</label>
                        <p class="text-gray-900">{{ $user->version_number }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.phone_number') }}</label>
                        <p class="text-gray-900">{{ $user->phone }}</p>
                        @if($user->hasVerifiedPhone())
                            <span class="text-green-600 text-sm">✓ {{ __('admin.verified') }}</span>
                        @else
                            <span class="text-red-600 text-sm">✗ {{ __('admin.not_verified') }}</span>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.user_type') }}</label>
                        <p class="text-gray-900 capitalize">{{ $user->user_type }}</p>
                    </div>

                    @if($user->profile)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('profile.date_of_birth') }}</label>
                            <p class="text-gray-900">{{ $user->profile->date_of_birth ? $user->profile->date_of_birth->format('M d, Y') : __('profile.not_provided') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('profile.address') }}</label>
                            <p class="text-gray-900">{{ $user->profile->address ?: __('profile.not_provided') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('profile.city') }}</label>
                            <p class="text-gray-900">{{ $user->profile->city ?: __('profile.not_provided') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('profile.country') }}</label>
                            <p class="text-gray-900">{{ $user->profile->country ?: __('profile.not_provided') }}</p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('profile.bio') }}</label>
                            <p class="text-gray-900">{{ $user->profile->bio ?: __('profile.no_bio_provided') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Plan Information -->
        <div class="mt-6 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('admin.current_plan') }}</h3>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xl font-bold text-gray-900">{{ $user->plan->name }}</p>
                    <p class="text-gray-600">{{ $user->plan->n_docs == -1 ? __('common.unlimited') : $user->plan->n_docs }} {{ __('transport.transport_documents') }}</p>
                    <p class="text-gray-600 text-sm mt-1">{{ $user->plan->description }}</p>
                </div>
                <div class="text-right">
                    @if($user->plan->is_free)
                        <span class="inline-block bg-green-100 text-green-800 text-sm px-3 py-1 rounded-full">{{ __('subscription_plans.free') }}</span>
                    @else
                        <span class="inline-block bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full">${{ $user->plan->price }}/{{ __('profile.month') }}</span>
                    @endif
                </div>
            </div>

            @if($features)
                <div class="mt-4">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">{{ __('admin.plan_features') }}</h4>
                    <div class="grid md:grid-cols-2 gap-2">
                        @foreach($features as $feature)
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-green-500 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-gray-700 text-sm">{{ $feature }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Account Information -->
        <div class="mt-6 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('admin.account_information') }}</h3>
            <div class="grid md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.member_since') }}</label>
                    <p class="text-gray-900">{{ $user->created_at->format('M d, Y') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.last_updated') }}</label>
                    <p class="text-gray-900">{{ $user->updated_at->format('M d, Y') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.phone_verified') }}</label>
                    <p class="text-gray-900">{{ $user->phone_verified_at ? $user->phone_verified_at->format('M d, Y') : __('admin.not_verified') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
