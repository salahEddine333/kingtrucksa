@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto mt-4">
        <div class="bg-white shadow rounded-lg">
            <!-- Header -->
            <div class="px-6 py-4 bg-gradient-to-r from-accent to-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-xl font-bold text-secondary">{{ __('vehicle.edit_vehicle') }}</h1>
                        <p class="text-gray-500 mt-1">{{ $vehicle->full_plate_number }}</p>
                    </div>
                    <a href="{{ route('vehicles.show', $vehicle) }}"
                       class="text-red-600 px-4 py-2 rounded-lg bg-red-50 hover:bg-red-100 transition duration-200 font-medium flex items-center">
                        <svg class="w-4 h-4 ltr:mr-1 rtl:ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        {{ __('vehicle.cancel') }}
                    </a>
                </div>
            </div>

            <!-- Form -->
            <div class="px-6 py-6">
                <form action="{{ route('vehicles.update', $vehicle) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Plate Number -->
                    <div>
                        <label for="plate_number" class="block text-sm font-medium text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline ltr:mr-1 rtl:ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a.997.997 0 01-1.414 0l-7-7A1.997 1.997 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            {{ __('vehicle.plate_number') }}
                        </label>
                        <div class="mt-1">
                            <input type="text" name="plate_number" id="plate_number"
                                   value="{{ old('plate_number', $vehicle->plate_number) }}"
                                   class="shadow-sm focus:ring-accent focus:border-accent block w-full sm:text-sm border-gray-300 rounded-md @error('plate_number') border-red-300 @enderror"
                                   required
                                   inputmode="numeric"
                                   maxlength="4"
                                   placeholder="0000">
                        </div>
                        @error('plate_number')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <script>
                        document.getElementById('plate_number').addEventListener('input', function(e) {
                            let value = e.target.value.replace(/\D/g, '');
                            if (value.length > 4) {
                                value = value.substring(0, 4);
                            }
                            e.target.value = value;
                        });

                        document.getElementById('plate_number').addEventListener('paste', function(e) {
                            e.preventDefault();
                            const pastedText = (e.clipboardData || window.clipboardData).getData('text');
                            let numericOnly = pastedText.replace(/\D/g, '');
                            if (numericOnly.length > 4) {
                                numericOnly = numericOnly.substring(0, 4);
                            }
                            e.target.value = numericOnly;
                        });
                    </script>

                    <!-- Plate Letters -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            <svg class="w-4 h-4 inline ltr:mr-1 rtl:ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                            </svg>
                            {{ __('vehicle.plate_letters') }}
                        </label>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label for="plate_right_letter" class="block text-xs font-medium text-gray-600 mb-1">{{ __('vehicle.right_letter') }}</label>
                                <select name="plate_right_letter" id="plate_right_letter"
                                        class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-accent focus:border-accent sm:text-sm rounded-md @error('plate_right_letter') border-red-300 @enderror"
                                        required>
                                    <option value="">{{ __('vehicle.select_letter') }}</option>
                                    @foreach($plateLetters as $letter)
                                        <option value="{{ $letter->name_ar }}"
                                            {{ old('plate_right_letter', $vehicle->plate_right_letter) == $letter->name_ar ? 'selected' : '' }}>
                                            {{ $letter->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('plate_right_letter')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="plate_middle_letter" class="block text-xs font-medium text-gray-600 mb-1">{{ __('vehicle.middle_letter') }}</label>
                                <select name="plate_middle_letter" id="plate_middle_letter"
                                        class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-accent focus:border-accent sm:text-sm rounded-md @error('plate_middle_letter') border-red-300 @enderror"
                                        required>
                                    <option value="">{{ __('vehicle.select_letter') }}</option>
                                    @foreach($plateLetters as $letter)
                                        <option value="{{ $letter->name_ar }}"
                                            {{ old('plate_middle_letter', $vehicle->plate_middle_letter) == $letter->name_ar ? 'selected' : '' }}>
                                            {{ $letter->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('plate_middle_letter')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="plate_left_letter" class="block text-xs font-medium text-gray-600 mb-1">{{ __('vehicle.left_letter') }}</label>
                                <select name="plate_left_letter" id="plate_left_letter"
                                        class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-accent focus:border-accent sm:text-sm rounded-md @error('plate_left_letter') border-red-300 @enderror"
                                        required>
                                    <option value="">{{ __('vehicle.select_letter') }}</option>
                                    @foreach($plateLetters as $letter)
                                        <option value="{{ $letter->name_ar }}"
                                            {{ old('plate_left_letter', $vehicle->plate_left_letter) == $letter->name_ar ? 'selected' : '' }}>
                                            {{ $letter->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('plate_left_letter')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Plate Type -->
                    <div>
                        <label for="plate_type_id" class="block text-sm font-medium text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline ltr:mr-1 rtl:ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            {{ __('vehicle.plate_type') }}
                        </label>
                        <select name="plate_type_id" id="plate_type_id"
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-accent focus:border-accent sm:text-sm rounded-md @error('plate_type_id') border-red-300 @enderror"
                                required>
                            <option value="">{{ __('vehicle.select_plate_type') }}</option>
                            @foreach($plateTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ old('plate_type_id', $vehicle->plate_type_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->{'name_' . app()->getLocale()} }}
                                </option>
                            @endforeach
                        </select>
                        @error('plate_type_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Vehicle Type -->
                    <div>
                        <label for="vehicle_type" class="block text-sm font-medium text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline ltr:mr-1 rtl:ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2v0a2 2 0 01-2 2H8a2 2 0 01-2-2v0a2 2 0 01-2-2V9a2 2 0 012-2h2z"></path>
                            </svg>
                            {{ __('vehicle.vehicle_type') }}
                        </label>
                        <div class="mt-1">
                            <input type="text" name="vehicle_type" id="vehicle_type"
                                   value="{{ old('vehicle_type', $vehicle->vehicle_type) }}"
                                   class="shadow-sm focus:ring-accent focus:border-accent block w-full sm:text-sm border-gray-300 rounded-md @error('vehicle_type') border-red-300 @enderror"
                                   placeholder="{{ __('vehicle.example_car') }}">
                        </div>
                        @error('vehicle_type')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Vehicle Model -->
                    <div>
                        <label for="vehicle_model" class="block text-sm font-medium text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline ltr:mr-1 rtl:ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                            {{ __('vehicle.vehicle_model') }}
                        </label>
                        <div class="mt-1">
                            <input type="text" name="vehicle_model" id="vehicle_model"
                                   value="{{ old('vehicle_model', $vehicle->vehicle_model) }}"
                                   class="shadow-sm focus:ring-accent focus:border-accent block w-full sm:text-sm border-gray-300 rounded-md @error('vehicle_model') border-red-300 @enderror"
                                   placeholder="{{ __('vehicle.example_model') }}">
                        </div>
                        @error('vehicle_model')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Locomotive Type -->
                    <div>
                        <label for="vehicle_locomotive_type_id" class="block text-sm font-medium text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline ltr:mr-1 rtl:ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            {{ __('vehicle.locomotive_type') }}
                        </label>
                        <select name="vehicle_locomotive_type_id" id="vehicle_locomotive_type_id"
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-accent focus:border-accent sm:text-sm rounded-md @error('vehicle_locomotive_type_id') border-red-300 @enderror"
                                required>
                            <option value="">{{ __('vehicle.select_locomotive_type') }}</option>
                            @foreach($locomotiveTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ old('vehicle_locomotive_type_id', $vehicle->vehicle_locomotive_type_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('vehicle_locomotive_type_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Driver -->
                    <div>
                        <label for="driver_id" class="block text-sm font-medium text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline ltr:mr-1 rtl:ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            {{ __('vehicle.driver') }}
                        </label>
                        <select name="driver_id" id="driver_id"
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-accent focus:border-accent sm:text-sm rounded-md @error('driver_id') border-red-300 @enderror"
                                required>
                            <option value="">{{ __('vehicle.select_driver') }}</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}"
                                    {{ old('driver_id', $vehicle->driver_id) == $driver->id ? 'selected' : '' }}>
                                    {{ $driver->name }} - {{ $driver->driver_phone }}
                                </option>
                            @endforeach
                        </select>
                        @error('driver_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 rtl:space-x-reverse pt-6 border-t border-gray-200">
                        <a href="{{ route('vehicles.show', $vehicle) }}"
                           class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent transition-colors duration-200">
                            {{ __('vehicle.cancel') }}
                        </a>
                        <button type="submit"
                                class="text-yellow-600 px-4 py-2 rounded-lg bg-yellow-50 hover:bg-yellow-100 transition duration-200 font-medium flex items-center">
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            {{ __('vehicle.save_changes') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
