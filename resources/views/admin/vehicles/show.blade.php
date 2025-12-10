@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-2 max-w-5xl mx-auto">
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ __('admin.vehicle_details') }}</h1>
                <p class="text-gray-600">{{ __('admin.view_vehicle_information') }}</p>
            </div>
            <div class="flex space-x-3 rtl:space-x-reverse">
                <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    {{ __('admin.edit_vehicle') }}
                </a>
                <a href="{{ route('admin.vehicles.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                    {{ __('admin.back_to_vehicles') }}
                </a>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Vehicle Profile Card -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="text-center">
                    <div class="w-24 h-24 bg-green-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0M15 17a2 2 0 104 0"></path>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $vehicle->vehicle_type ?: __('waybills.vehicle') }}</h2>
                    <p class="text-gray-600">{{ $vehicle->full_plate_number }}</p>
                    @if($vehicle->vehicle_model)
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full mt-2 bg-green-100 text-green-800">
                        {{ $vehicle->vehicle_model }}
                    </span>
                    @endif
                </div>
            </div>

            <!-- Vehicle Information -->
            <div class="md:col-span-2 bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-6">{{ __('admin.vehicle_information') }}</h3>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.plate_number') }}</label>
                        <p class="text-gray-900">{{ $vehicle->plate_number }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.plate_letters') }}</label>
                        <p class="text-gray-900">{{ $vehicle->plate_right_letter }} {{ $vehicle->plate_middle_letter }} {{ $vehicle->plate_left_letter }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.full_plate_number') }}</label>
                        <p class="text-gray-900 font-semibold">{{ $vehicle->full_plate_number }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.plate_type') }}</label>
                        <p class="text-gray-900">{{ $vehicle->plateType->{'name_' . app()->getLocale()} ?? __('common.not_available') }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.vehicle_type') }}</label>
                        <p class="text-gray-900">{{ $vehicle->vehicle_type ?: __('waybills.not_specified') }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.vehicle_model') }}</label>
                        <p class="text-gray-900">{{ $vehicle->vehicle_model ?: __('waybills.not_specified') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Driver Information -->
        @if($vehicle->driver)
            <div class="mt-6 bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('admin.assigned_driver') }}</h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('common.name') }}</label>
                        <p class="text-gray-900">{{ $vehicle->driver->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('common.phone') }}</label>
                        <p class="text-gray-900">{{ $vehicle->driver->driver_phone }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('profile.identity_num') }}</label>
                        <p class="text-gray-900">{{ $vehicle->driver->id_number ?: __('profile.not_provided') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('common.city') }}</label>
                        <p class="text-gray-900">{{ $vehicle->driver->driver_city ?: __('profile.not_provided') }}</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.drivers.show', $vehicle->driver) }}" class="text-blue-600 hover:text-blue-800">
                        {{ __('common.view') }} {{ __('admin.driver_details') }} →
                    </a>
                </div>
            </div>
        @endif

        <!-- Company Information -->
        @if($vehicle->driver && $vehicle->driver->user)
            <div class="mt-6 bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('admin.associated_user_company') }}</h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.company_name') }}</label>
                        <p class="text-gray-900">{{ $vehicle->driver->user->company_name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.user_type') }}</label>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                    {{ $vehicle->driver->user->user_type === 'individual' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                    {{ ucfirst($vehicle->driver->user->user_type) }}
                </span>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.contact') }} {{ __('admin.user') }}</label>
                        <p class="text-gray-900">{{ $vehicle->driver->user->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('common.phone') }}</label>
                        <p class="text-gray-900">{{ $vehicle->driver->user->phone ?: __('profile.not_provided') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.plan') }}</label>
                        <p class="text-gray-900">{{ $vehicle->driver->user->plan->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.member_since') }}</label>
                        <p class="text-gray-900">{{ $vehicle->driver->user->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.users.show', $vehicle->driver->user) }}" class="text-blue-600 hover:text-blue-800">
                        {{ __('common.view') }} {{ __('admin.user_details') }} →
                    </a>
                </div>
            </div>
        @endif

        <!-- Vehicle History -->
        <div class="mt-6 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('admin.vehicle_history') }}</h3>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.registered') }}</label>
                    <p class="text-gray-900">{{ $vehicle->created_at->format('M d, Y') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('transport.last_updated') }}</label>
                    <p class="text-gray-900">{{ $vehicle->updated_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
