@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-2 max-w-5xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">{{ __('admin.edit_vehicle') }}</h1>
            <p class="text-gray-600">{{ __('admin.update_vehicle_information') }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <form method="POST" action="{{ route('admin.vehicles.update', $vehicle) }}">
                @csrf
                @method('PUT')

                <!-- Plate Information -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('admin.plate_information') }}</h3>

                    <div class="mb-4">
                        <label for="plate_number" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.plate_number') }}</label>
                        <input type="text" id="plate_number" name="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 @error('plate_number') border-red-500 @enderror">
                        @error('plate_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label for="plate_right_letter" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.right_letter') }}</label>
                            <select id="plate_right_letter" name="plate_right_letter" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 @error('plate_right_letter') border-red-500 @enderror">
                                <option value="">{{ __('admin.select_letter') }}</option>
                                @foreach($plateLetters as $letter)
                                    <option value="{{ $letter->name_ar }}" {{ old('plate_right_letter', $vehicle->plate_right_letter) == $letter->name_ar ? 'selected' : '' }}>
                                        {{ $letter->name_ar }}
                                    </option>
                                @endforeach
                            </select>
                            @error('plate_right_letter')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="plate_middle_letter" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.middle_letter') }}</label>
                            <select id="plate_middle_letter" name="plate_middle_letter" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 @error('plate_middle_letter') border-red-500 @enderror">
                                <option value="">{{ __('admin.select_letter') }}</option>
                                @foreach($plateLetters as $letter)
                                    <option value="{{ $letter->name_ar }}" {{ old('plate_middle_letter', $vehicle->plate_middle_letter) == $letter->name_ar ? 'selected' : '' }}>
                                        {{ $letter->name_ar }}
                                    </option>
                                @endforeach
                            </select>
                            @error('plate_middle_letter')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="plate_left_letter" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.left_letter') }}</label>
                            <select id="plate_left_letter" name="plate_left_letter" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 @error('plate_left_letter') border-red-500 @enderror">
                                <option value="">{{ __('admin.select_letter') }}</option>
                                @foreach($plateLetters as $letter)
                                    <option value="{{ $letter->name_ar }}" {{ old('plate_left_letter', $vehicle->plate_left_letter) == $letter->name_ar ? 'selected' : '' }}>
                                        {{ $letter->name_ar }}
                                    </option>
                                @endforeach
                            </select>
                            @error('plate_left_letter')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="plate_type_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.plate_type') }}</label>
                        <select id="plate_type_id" name="plate_type_id" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 @error('plate_type_id') border-red-500 @enderror">
                            <option value="">{{ __('admin.select_plate_type') }}</option>
                            @foreach($plateTypes as $type)
                                <option value="{{ $type->id }}" {{ old('plate_type_id', $vehicle->plate_type_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->{'name_'.app()->getLocale()} }}
                                </option>
                            @endforeach
                        </select>
                        @error('plate_type_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Vehicle Information -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('admin.vehicle_information') }}</h3>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="vehicle_type" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.vehicle_type') }}</label>
                            <input type="text" id="vehicle_type" name="vehicle_type" value="{{ old('vehicle_type', $vehicle->vehicle_type) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 @error('vehicle_type') border-red-500 @enderror">
                            @error('vehicle_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="vehicle_model" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.vehicle_model') }}</label>
                            <input type="text" id="vehicle_model" name="vehicle_model" value="{{ old('vehicle_model', $vehicle->vehicle_model) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 @error('vehicle_model') border-red-500 @enderror">
                            @error('vehicle_model')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Locomotive Type -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('admin.locomotive_type') }}</h3>

                    <div>
                        <label for="vehicle_locomotive_type_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.locomotive_type') }}</label>
                        <select id="vehicle_locomotive_type_id" name="vehicle_locomotive_type_id" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 @error('vehicle_locomotive_type_id') border-red-500 @enderror">
                            <option value="">{{ __('admin.select_locomotive_type') }}</option>
                            @foreach($locomotiveTypes as $type)
                                <option value="{{ $type->id }}" {{ old('vehicle_locomotive_type_id', $vehicle->vehicle_locomotive_type_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('vehicle_locomotive_type_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Driver Assignment -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('admin.driver_assignment') }}</h3>

                    <div>
                        <label for="driver_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.assigned_driver') }}</label>
                        <select id="driver_id" name="driver_id" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 @error('driver_id') border-red-500 @enderror">
                            <option value="">{{ __('admin.select_driver') }}</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}" {{ old('driver_id', $vehicle->driver_id) == $driver->id ? 'selected' : '' }}>
                                    {{ $driver->name }} ({{ __('admin.driver_code') }}: {{ $driver->driver_code }}) - {{ $driver->user->company_name ?? __('admin.no_vehicle') }}
                                </option>
                            @endforeach
                        </select>
                        @error('driver_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('admin.vehicles.show', $vehicle) }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        {{ __('admin.cancel') }}
                    </a>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        {{ __('admin.update_vehicle') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
