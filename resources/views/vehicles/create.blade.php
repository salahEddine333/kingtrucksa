@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-green-600 via-emerald-600 to-teal-600 px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">{{ __('admin.create_new_vehicle') }}</h1>
                        <p class="text-green-100">{{ __('admin.add_vehicle_to_system') }}</p>
                    </div>
                    <a href="{{ route('vehicles.index') }}"
                       class="inline-flex items-center px-6 py-3 bg-white text-green-600 font-semibold rounded-xl hover:bg-green-50 transition-all duration-200 shadow-lg mt-4 sm:mt-0">
                        <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        {{ __('admin.back_to_vehicles') }}
                    </a>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('vehicles.store') }}" method="POST" class="p-8 space-y-8">
                @csrf

                <!-- Plate Information -->
                <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
                    <h3 class="text-lg font-semibold text-blue-900 mb-6 flex items-center">
                        <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a.997.997 0 01-1.414 0l-7-7A1.997 1.997 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        {{ __('admin.plate_information') }}
                    </h3>

                    <div class="space-y-6">
                        <div>
                            <label for="plate_number" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('admin.plate_number') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="plate_number" id="plate_number" value="{{ old('plate_number') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 @error('plate_number') border-red-500 @enderror">
                            @error('plate_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Plate Letters -->
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label for="plate_right_letter" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('admin.right_letter') }} <span class="text-red-500">*</span>
                                </label>
                                <select name="plate_right_letter" id="plate_right_letter" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 @error('plate_right_letter') border-red-500 @enderror">
                                    <option value="">{{ __('admin.select_letter') }}</option>
                                    @foreach($plateLetters ?? [] as $letter)
                                        <option value="{{ $letter->name_ar }}" {{ old('plate_right_letter') == $letter->name_ar ? 'selected' : '' }}>
                                            {{ $letter->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('plate_right_letter')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="plate_middle_letter" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('admin.middle_letter') }} <span class="text-red-500">*</span>
                                </label>
                                <select name="plate_middle_letter" id="plate_middle_letter" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 @error('plate_middle_letter') border-red-500 @enderror">
                                    <option value="">{{ __('admin.select_letter') }}</option>
                                    @foreach($plateLetters ?? [] as $letter)
                                        <option value="{{ $letter->name_ar }}" {{ old('plate_middle_letter') == $letter->name_ar ? 'selected' : '' }}>
                                            {{ $letter->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('plate_middle_letter')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="plate_left_letter" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('admin.left_letter') }} <span class="text-red-500">*</span>
                                </label>
                                <select name="plate_left_letter" id="plate_left_letter" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 @error('plate_left_letter') border-red-500 @enderror">
                                    <option value="">{{ __('admin.select_letter') }}</option>
                                    @foreach($plateLetters ?? [] as $letter)
                                        <option value="{{ $letter->name_ar }}" {{ old('plate_left_letter') == $letter->name_ar ? 'selected' : '' }}>
                                            {{ $letter->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('plate_left_letter')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="plate_type_id" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('admin.plate_type') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="plate_type_id" id="plate_type_id" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 @error('plate_type_id') border-red-500 @enderror">
                                <option value="">{{ __('admin.select_plate_type') }}</option>
                                @foreach($plateTypes ?? [] as $type)
                                    <option value="{{ $type->id }}" {{ old('plate_type_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->{'name_' . app()->getLocale()} }}
                                    </option>
                                @endforeach
                            </select>
                            @error('plate_type_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Vehicle Information -->
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                        <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        {{ __('admin.vehicle_information') }}
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="vehicle_type" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.vehicle_type') }}</label>
                            <input type="text" name="vehicle_type" id="vehicle_type" value="{{ old('vehicle_type') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 @error('vehicle_type') border-red-500 @enderror">
                            @error('vehicle_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="vehicle_model" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.vehicle_model') }}</label>
                            <input type="text" name="vehicle_model" id="vehicle_model" value="{{ old('vehicle_model') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 @error('vehicle_model') border-red-500 @enderror">
                            @error('vehicle_model')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Locomotive Type -->
                <div class="bg-yellow-50 rounded-xl p-6 border border-yellow-200">
                    <h3 class="text-lg font-semibold text-yellow-900 mb-6 flex items-center">
                        <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        {{ __('vehicle.locomotive_type') }}
                    </h3>

                    <div>
                        <label for="vehicle_locomotive_type_id" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('vehicle.locomotive_type') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="vehicle_locomotive_type_id" id="vehicle_locomotive_type_id" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 @error('vehicle_locomotive_type_id') border-red-500 @enderror">
                            <option value="">{{ __('vehicle.select_locomotive_type') }}</option>
                            @foreach($locomotiveTypes ?? [] as $type)
                                <option value="{{ $type->id }}" {{ old('vehicle_locomotive_type_id') == $type->id ? 'selected' : '' }}>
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
                <div class="bg-green-50 rounded-xl p-6 border border-green-200">
                    <h3 class="text-lg font-semibold text-green-900 mb-6 flex items-center">
                        <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        {{ __('admin.driver_assignment') }}
                    </h3>

                    <div>
                        <label for="driver_id" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('admin.assigned_driver') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="driver_id" id="driver_id" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 @error('driver_id') border-red-500 @enderror">
                            <option value="">{{ __('admin.select_driver') }}</option>
                            @foreach($drivers ?? [] as $driver)
                                <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                    {{ $driver->name }} - {{ $driver->driver_phone }}
                                </option>
                            @endforeach
                        </select>
                        @error('driver_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex flex-col sm:flex-row sm:justify-end space-y-3 sm:space-y-0 sm:space-x-4 rtl:space-x-reverse pt-6 border-t border-gray-200">
                    <a href="{{ route('vehicles.index') }}"
                       class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition-all duration-200 font-medium text-center">
                        {{ __('common.cancel') }}
                    </a>
                    <button type="submit"
                            class="px-6 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 hover:scale-105 transition-all duration-200 font-semibold shadow-lg flex items-center justify-center">
                        <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ __('admin.create_vehicle') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
