@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-2 max-w-4xl mx-auto mt-8">
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ __('admin.driver_details') }}</h1>
                <p class="text-gray-600">{{ __('admin.view_driver_information') }}</p>
            </div>
            <div class="flex space-x-3 rtl:space-x-reverse">
                <a href="{{ route('admin.drivers.edit', $driver) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    {{ __('admin.edit_driver') }}
                </a>
                <a href="{{ route('admin.drivers.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                    {{ __('admin.back_to_drivers') }}
                </a>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Driver Profile Card -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="text-center">
                    <div class="w-24 h-24 bg-blue-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $driver->name }}</h2>
                    <p class="text-gray-600">{{ __('admin.driver_code') }}: {{ $driver->id }}</p>
                </div>
            </div>

            <!-- Driver Information -->
            <div class="md:col-span-2 bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-6">{{ __('admin.driver_information') }}</h3>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('common.name') }}</label>
                        <p class="text-gray-900">{{ $driver->name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('profile.identity_num') }}</label>
                        <p class="text-gray-900">{{ $driver->id_number ?: __('profile.not_provided') }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.version_number') }}</label>
                        <p class="text-gray-900">{{ $driver->version_number }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('common.phone') }}</label>
                        <p class="text-gray-900">{{ $driver->driver_phone }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('common.city') }}</label>
                        <p class="text-gray-900">{{ $driver->driver_city ?: __('profile.not_provided') }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.document_number') }}</label>
                        <p class="text-gray-900">{{ $driver->document_number }}</p>
                    </div>

                    @if($driver->driver_note)
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.notes') }}</label>
                            <p class="text-gray-900">{{ $driver->driver_note }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Associated User Information -->
        @if($driver->user)
            <div class="mt-6 bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('admin.associated_user_company') }}</h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.company_name') }}</label>
                        <p class="text-gray-900">{{ $driver->user->company_name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.user_type') }}</label>
                        <p class="text-gray-900 capitalize">{{ $driver->user->user_type }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.contact') }} {{ __('admin.user') }}</label>
                        <p class="text-gray-900">{{ $driver->user->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('common.phone') }}</label>
                        <p class="text-gray-900">{{ $driver->user->phone ?: __('profile.not_provided') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.plan') }}</label>
                        <p class="text-gray-900">{{ $driver->user->plan->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.member_since') }}</label>
                        <p class="text-gray-900">{{ $driver->user->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Account Information -->
        <div class="mt-6 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('admin.account_information') }}</h3>
            <div class="grid md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.created') }}</label>
                    <p class="text-gray-900">{{ $driver->created_at->format('M d, Y') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.last_updated') }}</label>
                    <p class="text-gray-900">{{ $driver->updated_at->format('M d, Y') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('common.status') }}</label>
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                    {{ __('admin.active') }}
                </span>
                </div>
            </div>
        </div>
    </div>
@endsection
