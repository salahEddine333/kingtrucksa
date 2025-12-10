@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center">
                        @if($driver->user && $driver->user->profile && $driver->user->profile->avatar)
                            <img src="{{ Storage::url($driver->user->profile->avatar) }}" alt="{{ __('profile.profile_picture') }}"
                                 class="w-16 h-16 rounded-full object-cover bg-white shadow-lg {{ app()->getLocale() == 'ar' ? 'ml-6' : 'mr-6' }}">
                        @else
                            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center {{ app()->getLocale() == 'ar' ? 'ml-6' : 'mr-6' }}">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <h1 class="text-3xl font-bold text-white mb-1">{{ $driver->name }}</h1>
                            <p class="text-blue-100">{{ __('admin.driver_code') }}: {{ $driver->driver_code ?? $driver->id }} | {{ $driver->id_number }} / {{ $driver->version_number }}</p>
                        </div>
                    </div>
                    <div class="mt-4 sm:mt-0 flex space-x-3 rtl:space-x-reverse">
                        <a href="{{ route('drivers.edit', $driver) }}"
                           class="inline-flex items-center px-6 py-3 bg-white text-blue-600 font-semibold rounded-xl hover:bg-blue-50 transition-all duration-200 shadow-lg">
                            <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            {{ __('admin.edit_driver') }}
                        </a>
                        <a href="{{ route('drivers.index') }}"
                           class="inline-flex items-center px-6 py-3 bg-blue-500 text-white font-semibold rounded-xl hover:bg-blue-600 transition-all duration-200 shadow-lg">
                            <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            {{ __('admin.back_to_drivers') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Basic Information -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                                </svg>
                                {{ __('admin.personal_information') }}
                            </h3>

                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('admin.driver_code') }}</label>
                                        <p class="text-lg font-semibold text-gray-900 bg-white px-4 py-2 rounded-lg border">{{ $driver->driver_code ?? $driver->id }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('profile.full_name') }}</label>
                                        <p class="text-lg font-semibold text-gray-900">{{ $driver->name }}</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('admin.driver_type') }}</label>
                                        @if($driver->driver_type)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                            {{ $driver->driver_type === 'main' ? 'bg-blue-100 text-blue-800' : ($driver->driver_type === 'assistant' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800') }}">
                                            {{ ucfirst($driver->driver_type) }}
                                        </span>
                                        @else
                                            <span class="text-gray-500">{{ __('common.not_specified') }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('profile.identity_num') }}</label>
                                        <p class="text-sm text-gray-900">{{ $driver->id_number ?? __('profile.not_provided') }}</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('admin.version_number') }}</label>
                                        <p class="text-sm text-gray-900">{{ $driver->version_number }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('admin.document_number') }}</label>
                                        <p class="text-sm text-gray-900">{{ $driver->document_number }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                {{ __('admin.contact') }}
                            </h3>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('profile.phone_number') }}</label>
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 text-green-600 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                        </svg>
                                        <p class="text-lg font-medium text-gray-900">{{ $driver->driver_phone }}</p>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('profile.city') }}</label>
                                    @if($driver->driver_city)
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 text-red-600 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                            <p class="text-sm text-gray-900">{{ $driver->driver_city }}</p>
                                        </div>
                                    @else
                                        <span class="text-gray-500">{{ __('common.not_specified') }}</span>
                                    @endif
                                </div>

                                @if($driver->parentDriver)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('admin.associated_user_company') }}</label>
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 text-blue-600 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            <p class="text-sm text-gray-900">{{ $driver->parentDriver->name }} ({{ $driver->parentDriver->driver_code }})</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notes Section -->
                @if($driver->driver_note)
                    <div class="mt-8">
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                {{ __('admin.notes') }}
                            </h3>
                            <div class="bg-white p-4 rounded-lg border border-gray-200">
                                <p class="text-gray-700 leading-relaxed">{{ $driver->driver_note }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Timestamps -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm text-gray-500">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            {{ __('common.created_at') }}: {{ $driver->created_at->format('M j, Y g:i A') }}
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"></path>
                            </svg>
                            {{ __('common.updated_at') }}: {{ $driver->updated_at->format('M j, Y g:i A') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
