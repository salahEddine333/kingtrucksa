@extends('layouts.app')
@php
    $lang = app()->getLocale() === 'ar' ? 'arabic' : 'english';
@endphp

@section('title', __('trips.edit.title'))

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ __('trips.edit.title') }}</h1>
                    <p class="text-gray-600">{{ __('trips.edit.description') }}</p>
                    @if($trip->bayan_trip_id)
                        <div class="mt-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Bayan Trip ID: {{ $trip->bayan_trip_id }}
                            </span>
                        </div>
                    @endif
                </div>
                <div class="flex space-x-3 rtl:space-x-reverse">
                    <a href="{{ route('trips.show', $trip) }}"
                       class="inline-flex items-center px-6 py-3 bg-gray-100 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-200 transition duration-200 shadow-sm hover:shadow-md">
                        <svg class="w-5 h-5 mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        {{ __('trips.edit.view_trip') }}
                    </a>
                    <a href="{{ route('trips.index') }}"
                       class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition duration-200 shadow-sm hover:shadow-md">
                        <svg class="w-5 h-5 mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        {{ __('trips.create.back_to_trips') }}
                    </a>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="mb-12">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4 rtl:space-x-reverse">
                        <!-- Step 1 -->
                        <div class="step-indicator flex items-center" data-step="1">
                            <div class="step-circle active flex items-center justify-center w-12 h-12 rounded-full bg-indigo-600 text-white font-semibold transition-all duration-300">
                                1
                            </div>
                            <div class="ml-3 rtl:mr-3 hidden sm:block">
                                <p class="text-sm font-medium text-indigo-600">{{ __('common.step') }} 1</p>
                                <p class="text-xs text-gray-500">{{ __('trips.step1.title') }}</p>
                            </div>
                        </div>

                        <!-- Connector -->
                        <div class="step-connector w-16 h-1 bg-gray-200 rounded-full">
                            <div class="connector-progress h-full bg-indigo-600 rounded-full transition-all duration-500" style="width: 0%"></div>
                        </div>

                        <!-- Step 2 -->
                        <div class="step-indicator flex items-center" data-step="2">
                            <div class="step-circle flex items-center justify-center w-12 h-12 rounded-full bg-gray-200 text-gray-500 font-semibold transition-all duration-300">
                                2
                            </div>
                            <div class="ml-3 rtl:mr-3 hidden sm:block">
                                <p class="text-sm font-medium text-gray-500">{{ __('common.step') }} 2</p>
                                <p class="text-xs text-gray-400">{{ __('trips.step2.title') }}</p>
                            </div>
                        </div>

                        <!-- Connector -->
                        <div class="step-connector w-16 h-1 bg-gray-200 rounded-full">
                            <div class="connector-progress h-full bg-indigo-600 rounded-full transition-all duration-500" style="width: 0%"></div>
                        </div>

                        <!-- Step 3 -->
                        <div class="step-indicator flex items-center" data-step="3">
                            <div class="step-circle flex items-center justify-center w-12 h-12 rounded-full bg-gray-200 text-gray-500 font-semibold transition-all duration-300">
                                3
                            </div>
                            <div class="ml-3 rtl:mr-3 hidden sm:block">
                                <p class="text-sm font-medium text-gray-500">{{ __('common.step') }} 3</p>
                                <p class="text-xs text-gray-400">{{ __('trips.step3.title') }}</p>
                            </div>
                        </div>

                        <!-- Connector -->
                        <div class="step-connector w-16 h-1 bg-gray-200 rounded-full">
                            <div class="connector-progress h-full bg-indigo-600 rounded-full transition-all duration-500" style="width: 0%"></div>
                        </div>

                        <!-- Step 4 -->
                        <div class="step-indicator flex items-center" data-step="4">
                            <div class="step-circle flex items-center justify-center w-12 h-12 rounded-full bg-gray-200 text-gray-500 font-semibold transition-all duration-300">
                                4
                            </div>
                            <div class="ml-3 rtl:mr-3 hidden sm:block">
                                <p class="text-sm font-medium text-gray-500">{{ __('common.step') }} 4</p>
                                <p class="text-xs text-gray-400">{{ __('trips.step4.title') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Container -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <form action="{{ route('trips.update', $trip) }}" method="POST" id="trip-form" class="space-y-0">
                    @csrf
                    @method('PUT')

                    <!-- Step 1: Trip Information -->
                    <div class="step-content active" id="step-1">
                        <div class="p-8 sm:p-12">
                            <div class="text-center mb-8">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-100 rounded-full mb-4">
                                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ __('trips.step1.title') }}</h2>
                                <p class="text-gray-600">{{ __('trips.step1.description') }}</p>
                            </div>

                            <div class="max-w-4xl mx-auto space-y-8">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div class="space-y-2">
                                        <label for="received_date" class="block text-sm font-semibold text-gray-700">{{ __('trips.create.receive_date') }}</label>
                                        <input type="date" name="received_date" id="received_date"
                                               value="{{ old('received_date', $trip->received_date->format('Y-m-d')) }}"
                                               class="w-full px-4 py-3 rounded-xl border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200 @error('received_date') border-red-500 @enderror">
                                        @error('received_date')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="space-y-2">
                                        <label for="expected_delivery_date" class="block text-sm font-semibold text-gray-700">{{ __('trips.create.expected_delivery_date') }}</label>
                                        <input type="date" name="expected_delivery_date" id="expected_delivery_date"
                                               value="{{ old('expected_delivery_date', $trip->expected_delivery_date->format('Y-m-d')) }}"
                                               class="w-full px-4 py-3 rounded-xl border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200 @error('expected_delivery_date') border-red-500 @enderror">
                                        @error('expected_delivery_date')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label for="notes" class="block text-sm font-semibold text-gray-700">{{ __('trips.create.notes') }}</label>
                                    <textarea name="notes" id="notes" rows="4"
                                              class="w-full px-4 py-3 rounded-xl border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200 @error('notes') border-red-500 @enderror"
                                              placeholder="{{ __('trips.create.notes_placeholder') }}">{{ old('notes', $trip->notes) }}</textarea>
                                    @error('notes')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Driver & Vehicle Information -->
                    <div class="step-content hidden" id="step-2">
                        <div class="p-8 sm:p-12">
                            <div class="text-center mb-8">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ __('trips.step2.title') }}</h2>
                                <p class="text-gray-600">{{ __('trips.step2.description') }}</p>
                            </div>

                            <div class="max-w-4xl mx-auto space-y-8">
                                <!-- Driver Information -->
                                <div class="bg-green-50 rounded-xl p-6 border border-green-200">
                                    <h3 class="text-lg font-semibold text-green-900 mb-6 flex items-center">
                                        <svg class="w-5 h-5 mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        {{ __('trips.create.driver_info') }}
                                    </h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-2">
                                            <label for="driver_id" class="block text-sm font-semibold text-gray-700">{{ __('trips.create.main_driver') }}</label>
                                            <select name="driver_id" id="driver_id"
                                                    class="tom-select w-full rounded-xl border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('driver_id') border-red-500 @enderror">
                                                <option value="">{{ __('trips.create.select_driver') }}</option>
                                                @foreach($drivers ?? [] as $driver)
                                                    <option value="{{ $driver->id }}" {{ old('driver_id', $trip->driver_id) == $driver->id ? 'selected' : '' }}>
                                                        {{ $driver->name }} - {{ $driver->id_number }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('driver_id')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="space-y-2">
                                            <label for="extra_driver_id" class="block text-sm font-semibold text-gray-700">{{ __('trips.create.extra_driver') }}</label>
                                            <select name="extra_driver_id" id="extra_driver_id"
                                                    class="tom-select w-full rounded-xl border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                <option value="">{{ __('trips.create.select_driver') }}</option>
                                                @foreach($drivers ?? [] as $driver)
                                                    <option value="{{ $driver->id }}" {{ old('extra_driver_id', $trip->extra_driver_id) == $driver->id ? 'selected' : '' }}>
                                                        {{ $driver->name }} - {{ $driver->id_number }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Vehicle Information -->
                                <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
                                    <h3 class="text-lg font-semibold text-blue-900 mb-6 flex items-center">
                                        <svg class="w-5 h-5 mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2v0a2 2 0 01-2 2H8a2 2 0 01-2-2v-2a2 2 0 01-2-2V9a2 2 0 012-2h2z"></path>
                                        </svg>
                                        {{ __('trips.create.vehicle_info') }}
                                    </h3>
                                    <div class="space-y-2">
                                        <label for="vehicle_id" class="block text-sm font-semibold text-gray-700">{{ __('trips.create.vehicle') }}</label>
                                        <select name="vehicle_id" id="vehicle_id"
                                                class="tom-select w-full rounded-xl border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('vehicle_id') border-red-500 @enderror">
                                            <option value="">{{ __('trips.create.select_vehicle') }}</option>
                                            @foreach($vehicles ?? [] as $vehicle)
                                                <option value="{{ $vehicle->id }}" {{ old('vehicle_id', $trip->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
                                                    {{ $vehicle->plate_number }} - {{ $vehicle->plate_right_letter }}{{ $vehicle->plate_middle_letter }}{{ $vehicle->plate_left_letter }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('vehicle_id')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Waybills -->
                    <div class="step-content hidden" id="step-3">
                        <div class="p-8 sm:p-12">
                            <div class="text-center mb-8">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-purple-100 rounded-full mb-4">
                                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ __('trips.step3.title') }}</h2>
                                <p class="text-gray-600">{{ __('trips.step3.description') }}</p>
                            </div>

                            <div class="max-w-6xl mx-auto">
                                <div class="bg-purple-50 rounded-xl p-6 border border-purple-200 mb-8">
                                    <div class="flex justify-between items-center my-4">
                                        <h3 class="text-lg font-semibold text-purple-900 flex items-center">
                                            <svg class="w-5 h-5 mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            {{ __('trips.create.waybills') }}
                                        </h3>
                                        <button type="button" id="add-waybill"
                                                class="inline-flex items-center px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-xl transition duration-200 transform hover:scale-105 shadow-lg">
                                            <svg class="w-5 h-5 mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            {{ __('trips.create.add_waybill') }}
                                        </button>
                                    </div>
                                </div>

                                <div id="waybills-container" class="space-y-6">
                                    <!-- Existing waybills will be loaded here -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Review & Submit -->
                    <div class="step-content hidden" id="step-4">
                        <div class="p-8 sm:p-12">
                            <div class="text-center mb-8">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-emerald-100 rounded-full mb-4">
                                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ __('trips.step4.title') }}</h2>
                                <p class="text-gray-600">{{ __('trips.step4.description') }}</p>
                            </div>

                            <div class="max-w-4xl mx-auto mt-8">
                                <div id="review-content" class="space-y-6">
                                    <!-- Review content will be populated by JavaScript -->
                                </div>

                                <div class="mt-8 p-6 bg-emerald-50 rounded-xl border border-emerald-200">
                                    <div class="flex items-center text-emerald-800">
                                        <svg class="w-5 h-5 mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <p class="font-medium">{{ __('trips.step4.note') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="bg-gray-50 px-8 py-6 sm:px-12 border-t border-gray-200">
                        <div class="flex justify-between items-center my-4">
                            <button type="button" id="prev-btn"
                                    class="hidden inline-flex items-center px-6 py-3 bg-white border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition duration-200 shadow-sm">
                                <svg class="w-5 h-5 mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                                {{ __('common.previous') }}
                            </button>

                            <div class="flex space-x-4 rtl:space-x-reverse">
                                <a href="{{ route('trips.show', $trip) }}"
                                   class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition duration-200 shadow-sm">
                                    {{ __('common.cancel') }}
                                </a>

                                <button type="button" id="next-btn"
                                        class="inline-flex items-center px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl transition duration-200 transform hover:scale-105 shadow-lg">
                                    {{ __('common.next') }}
                                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </button>

                                <button type="submit" id="submit-btn"
                                        class="hidden inline-flex items-center px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl transition duration-200 transform hover:scale-105 shadow-lg">
                                    <svg class="w-5 h-5 mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    {{ __('trips.create.update_trip') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tom Select CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">

    <!-- Tom Select JS -->
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

    <style>
        .step-content {
            opacity: 0;
            transform: translateX(20px);
            transition: all 0.3s ease-in-out;
        }

        .step-content.active {
            opacity: 1;
            transform: translateX(0);
        }

        .step-circle.active {
            background-color: #4f46e5;
            color: white;
            transform: scale(1.1);
        }

        .step-circle.completed {
            background-color: #10b981;
            color: white;
        }

        .waybill-form {
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .waybill-form:hover {
            border-color: #8b5cf6;
            box-shadow: 0 10px 25px -5px rgba(139, 92, 246, 0.1);
        }

        .ts-wrapper.has-error .ts-control {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
        }

        .ts-wrapper.has-error {
            border-color: #ef4444 !important;
        }

        .error-message {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: block;
        }
    </style>

    <script>
        let currentStep = 1;
        const totalSteps = 4;
        let waybillIndex = 0;
        let tomSelectInstances = [];

        // Data for Tom Select
        const cities = @json($cities ?? []);
        const goodTypes = @json($goodTypes ?? []);
        const paymentMethods = @json($paymentMethods ?? []);
        const existingWaybills = @json($trip->waybills->load(['items', 'senderCity', 'recipientCity']) ?? []);

        // Helper functions
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        function clearFieldError(element) {
            if (!element) return;

            element.classList.remove('border-red-500');
            const wrapper = element.closest('.ts-wrapper') || element.parentElement;
            if (wrapper) {
                wrapper.classList.remove('has-error');
                const errorMsg = wrapper.querySelector('.error-message');
                if (errorMsg) {
                    errorMsg.remove();
                }
            }
        }

        function clearWaybillCityError(waybillForm) {
            const errorContainer = waybillForm.querySelector('.city-validation-error-container');
            if (errorContainer) {
                errorContainer.style.display = 'none';
                const errorMsgElement = errorContainer.querySelector('.error-message');
                if (errorMsgElement) {
                    errorMsgElement.textContent = '';
                }
            }
        }

        function showWaybillCityError(waybillForm) {
            const errorContainer = waybillForm.querySelector('.city-validation-error-container');
            if (errorContainer) {
                errorContainer.style.display = 'block';
                const currentLocale = '{{ app()->getLocale() }}';
                const translations = {
                    en: 'At least one of sender city or recipient city must be from Saudi Arabia.',
                    ar: 'يجب أن تكون مدينة المرسل أو مدينة المستقبل من المملكة العربية السعودية على الأقل.',
                    ur: 'کم از کم ایک شہر یا تو بھیجنے والے یا وصول کنندہ کے شہر سے سعودی عرب کے لیے ہونا چاہیے۔'
                };
                const errorMessage = translations[currentLocale] || translations.en;

                // Find or create the error message element
                let errorMsgElement = errorContainer.querySelector('.error-message');
                if (!errorMsgElement) {
                    errorMsgElement = document.createElement('p');
                    errorMsgElement.className = 'error-message mt-1 text-sm text-red-600';
                    errorContainer.appendChild(errorMsgElement);
                }

                // Set the text content
                errorMsgElement.textContent = errorMessage;
            }
        }

        // Initialize the wizard
        document.addEventListener('DOMContentLoaded', function() {
            initializeTomSelect();
            loadExistingWaybills();
            updateStepDisplay();

            // Event listeners
            document.getElementById('next-btn').addEventListener('click', nextStep);
            document.getElementById('prev-btn').addEventListener('click', prevStep);
            document.getElementById('add-waybill').addEventListener('click', addWaybillForm);
        });

        function loadExistingWaybills() {
            existingWaybills.forEach((waybill, index) => {
                addWaybillForm(waybill);
            });

            // If no existing waybills, add one empty form
            if (existingWaybills.length === 0) {
                addWaybillForm();
            }
        }

        function nextStep() {
            if (validateCurrentStep()) {
                if (currentStep < totalSteps) {
                    currentStep++;
                    updateStepDisplay();
                    if (currentStep === 4) {
                        generateReview();
                    }
                }
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                currentStep--;
                updateStepDisplay();
            }
        }

        function updateStepDisplay() {
            // Hide all steps
            document.querySelectorAll('.step-content').forEach(step => {
                step.classList.add('hidden');
                step.classList.remove('active');
            });

            // Show current step
            const currentStepElement = document.getElementById(`step-${currentStep}`);
            currentStepElement.classList.remove('hidden');
            setTimeout(() => {
                currentStepElement.classList.add('active');
            }, 50);

            // Update progress indicators
            updateProgressIndicators();

            // Update navigation buttons
            updateNavigationButtons();
        }

        function updateProgressIndicators() {
            document.querySelectorAll('.step-indicator').forEach((indicator, index) => {
                const stepNum = index + 1;
                const circle = indicator.querySelector('.step-circle');
                const stepText = indicator.querySelectorAll('p');

                if (stepNum < currentStep) {
                    circle.classList.remove('active');
                    circle.classList.add('completed');
                    circle.innerHTML = '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>';
                    stepText.forEach(p => {
                        p.classList.remove('text-gray-500', 'text-gray-400');
                        p.classList.add('text-emerald-600');
                    });
                } else if (stepNum === currentStep) {
                    circle.classList.add('active');
                    circle.classList.remove('completed');
                    circle.textContent = stepNum;
                    stepText.forEach(p => {
                        p.classList.remove('text-gray-500', 'text-gray-400', 'text-emerald-600');
                        p.classList.add('text-indigo-600');
                    });
                } else {
                    circle.classList.remove('active', 'completed');
                    circle.textContent = stepNum;
                    stepText.forEach(p => {
                        p.classList.remove('text-indigo-600', 'text-emerald-600');
                        p.classList.add('text-gray-500', 'text-gray-400');
                    });
                }
            });

            // Update progress connectors
            document.querySelectorAll('.connector-progress').forEach((connector, index) => {
                const progress = index < currentStep - 1 ? 100 : 0;
                connector.style.width = `${progress}%`;
            });
        }

        function updateNavigationButtons() {
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            const submitBtn = document.getElementById('submit-btn');

            // Previous button
            if (currentStep === 1) {
                prevBtn.classList.add('hidden');
            } else {
                prevBtn.classList.remove('hidden');
            }

            // Next/Submit buttons
            if (currentStep === totalSteps) {
                nextBtn.classList.add('hidden');
                submitBtn.classList.remove('hidden');
            } else {
                nextBtn.classList.remove('hidden');
                submitBtn.classList.add('hidden');
            }
        }

        function validateCurrentStep() {
            let isValid = true;
            const currentStepElement = document.getElementById(`step-${currentStep}`);

            // Remove previous error states
            currentStepElement.querySelectorAll('.border-red-500').forEach(el => {
                el.classList.remove('border-red-500');
            });
            currentStepElement.querySelectorAll('.error-message').forEach(el => {
                el.remove();
            });
            currentStepElement.querySelectorAll('.ts-wrapper.has-error').forEach(el => {
                el.classList.remove('has-error');
            });

            // Clear all waybill city errors
            document.querySelectorAll('.city-validation-error-container').forEach(container => {
                container.style.display = 'none';
                const errorMsg = container.querySelector('.error-message');
                if (errorMsg) {
                    errorMsg.textContent = '';
                }
            });

            // Validate required fields based on current step
            switch (currentStep) {
                case 1:
                    // Validate trip information
                    const receivedDate = document.getElementById('received_date');
                    const expectedDate = document.getElementById('expected_delivery_date');

                    if (!receivedDate.value) {
                        receivedDate.classList.add('border-red-500');
                        isValid = false;
                    }
                    if (!expectedDate.value) {
                        expectedDate.classList.add('border-red-500');
                        isValid = false;
                    }
                    break;

                case 2:
                    // Validate driver and vehicle
                    const driverId = document.getElementById('driver_id');
                    const vehicleId = document.getElementById('vehicle_id');

                    if (!driverId.value) {
                        addErrorToField(driverId, 'driver');
                        isValid = false;
                    }
                    if (!vehicleId.value) {
                        addErrorToField(vehicleId, 'vehicle');
                        isValid = false;
                    }
                    break;

                case 3:
                    // Validate waybills
                    const waybillForms = document.querySelectorAll('.waybill-form');
                    if (waybillForms.length === 0) {
                        alert('{{ __("trips.validation.at_least_one_waybill_required") }}');
                        isValid = false;
                    } else {
                        waybillForms.forEach(form => {
                            const index = form.dataset.index;
                            const recipientCityElement = form.querySelector(`select[name="waybills[${index}][recipient_city_id]"]`);
                            const senderCityElement = form.querySelector(`select[name="waybills[${index}][sender_city_id]"]`);
                            const quantity = form.querySelector(`input[name="waybills[${index}][quantity]"]`);
                            const weight = form.querySelector(`input[name="waybills[${index}][weight]"]`);
                            const unite = form.querySelector(`select[name="waybills[${index}][unite]"]`);
                            const goodTypeId = form.querySelector(`select[name="waybills[${index}][good_type_id]"]`);

                            // Get values from Tom Select or original elements
                            let recipientCityId, senderCityId;

                            if (recipientCityElement?.tomselect) {
                                recipientCityId = recipientCityElement.tomselect.getValue();
                            } else {
                                recipientCityId = recipientCityElement?.value;
                            }

                            if (senderCityElement?.tomselect) {
                                senderCityId = senderCityElement.tomselect.getValue();
                            } else {
                                senderCityId = senderCityElement?.value;
                            }

                            console.log('Step 3 Validation - Cities:', { senderCityId, recipientCityId });

                            // Check required fields
                            const requiredFields = [];

                            if (!senderCityId) requiredFields.push({ element: senderCityElement, name: 'sender_city' });
                            if (!recipientCityId) requiredFields.push({ element: recipientCityElement, name: 'recipient_city' });
                            if (quantity && !quantity.value) requiredFields.push({ element: quantity, name: 'quantity' });
                            if (weight && !weight.value) requiredFields.push({ element: weight, name: 'weight' });
                            if (unite && !unite.value) requiredFields.push({ element: unite, name: 'unite' });
                            if (goodTypeId && !goodTypeId.value) requiredFields.push({ element: goodTypeId, name: 'good_type' });

                            requiredFields.forEach(field => {
                                if (field.element) {
                                    addErrorToField(field.element, field.name);
                                    isValid = false;
                                }
                            });

                            // Validate city country code only if both cities are selected AND they are different
                            if (senderCityId && recipientCityId) {
                                if (senderCityId !== recipientCityId) {
                                    if (!validateWaybillCities(form)) {
                                        isValid = false;
                                    }
                                } else {
                                    // Same city - always valid, clear any previous errors
                                    clearWaybillCityError(form);
                                }
                            }
                        });
                    }
                    break;
            }

            if (!isValid) {
                // Scroll to first error
                const firstError = currentStepElement.querySelector('.border-red-500, .ts-wrapper.has-error');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }

            return isValid;
        }

        function addErrorToField(element, fieldName) {
            const translations = {
                en: {
                    validation: {
                        at_least_one_waybill_required: 'At least one waybill is required.',
                        field_required: ':field is required',
                        sender_city: 'sender city',
                        recipient_city: 'recipient city',
                        quantity: 'quantity',
                        weight: 'weight',
                        good_type: 'good type',
                        cities_at_least_one_must_be_saudi_arabia: 'At least one of sender city or recipient city must be from Saudi Arabia.'
                    }
                },
                ar: {
                    validation: {
                        at_least_one_waybill_required: 'مطلوب بوليصة شحن واحدة على الأقل.',
                        field_required: ':field مطلوب',
                        sender_city: 'مدينة المرسل',
                        recipient_city: 'مدينة المستلم',
                        quantity: 'الكمية',
                        weight: 'الوزن',
                        good_type: 'نوع البضاعة',
                        cities_at_least_one_must_be_saudi_arabia: 'يجب أن تكون مدينة المرسل أو مدينة المستقبل من المملكة العربية السعودية على الأقل.'
                    }
                },
                ur: {
                    validation: {
                        at_least_one_waybill_required: 'کم از کم ایک وے بل درکار ہے۔',
                        field_required: ':field درکار ہے',
                        sender_city: 'مرسل کا شہر',
                        recipient_city: 'وصول کنندہ کا شہر',
                        quantity: 'مقدار',
                        weight: 'وزن',
                        good_type: 'سامان کی قسم',
                        cities_at_least_one_must_be_saudi_arabia: 'کم از کم ایک شہر یا تو بھیجنے والے یا وصول کنندہ کے شہر سے سعودی عرب کے لیے ہونا چاہیے۔'
                    }
                }
            };
            const currentLocale = '{{ app()->getLocale() }}';
            function getFieldName(field) {
                const fieldNames = {
                    'sender_city': translations[currentLocale].validation.sender_city,
                    'recipient_city': translations[currentLocale].validation.recipient_city,
                    'quantity': translations[currentLocale].validation.quantity,
                    'weight': translations[currentLocale].validation.weight,
                    'good_type': translations[currentLocale].validation.good_type,
                    'cities_at_least_one_must_be_saudi_arabia': translations[currentLocale].validation.cities_at_least_one_must_be_saudi_arabia,
                };
                return fieldNames[field] || field;
            }
            element.classList.add('border-red-500');
            const wrapper = element.closest('.ts-wrapper') || element.parentElement;
            if (wrapper && !wrapper.querySelector('.error-message')) {
                wrapper.classList.add('has-error');
                const errorMsg = document.createElement('p');
                errorMsg.className = 'error-message mt-1 text-sm text-red-600';
                const translatedFieldName = getFieldName(`${fieldName.replace(' ', '_').toLowerCase()}`);
                errorMsg.textContent = translations[currentLocale].validation.field_required.replace(':field', translatedFieldName);
                wrapper.appendChild(errorMsg);
            }
        }

        function generateReview() {
            const reviewContent = document.getElementById('review-content');
            let reviewHtml = '';

            // Trip Information Review
            reviewHtml += `
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    {{ __('trips.step1.title') }}
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="font-medium text-gray-600">{{ __('trips.index.table.received_date') }}:</span>
                        <span class="ml-2">${document.getElementById('received_date').value || 'Not specified'}</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-600">{{ __('trips.index.table.expected_delivery') }}:</span>
                        <span class="ml-2">${document.getElementById('expected_delivery_date').value || 'Not specified'}</span>
                    </div>
                    <div class="md:col-span-2">
                        <span class="font-medium text-gray-600">{{ __('trips.create.notes') }}:</span>
                        <span class="ml-2">${document.getElementById('notes').value || 'No notes'}</span>
                    </div>
                </div>
            </div>
        `;

            // Driver & Vehicle Review
            const driverSelect = document.getElementById('driver_id');
            const extraDriverSelect = document.getElementById('extra_driver_id');
            const vehicleSelect = document.getElementById('vehicle_id');

            reviewHtml += `
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    {{ __('trips.step2.title') }}
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="font-medium text-gray-600">{{ __('trips.create.main_driver') }}:</span>
                        <span class="ml-2">${driverSelect.selectedOptions[0]?.text || 'Not selected'}</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-600">{{ __('trips.create.extra_driver') }}:</span>
                        <span class="ml-2">${extraDriverSelect.selectedOptions[0]?.text || 'Not selected'}</span>
                    </div>
                    <div class="md:col-span-2">
                        <span class="font-medium text-gray-600">{{ __('trips.create.vehicle') }}:</span>
                        <span class="ml-2">${vehicleSelect.selectedOptions[0]?.text || 'Not selected'}</span>
                    </div>
                </div>
            </div>
        `;

            // Waybills Review
            const waybillForms = document.querySelectorAll('.waybill-form');
            reviewHtml += `
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    {{ __('trips.waybills') }} (${waybillForms.length})
                </h3>
                <div class="space-y-4">
        `;

            waybillForms.forEach((form, index) => {
                const senderName = form.querySelector(`input[name="waybills[${form.dataset.index}][sender_name]"]`)?.value || 'Not specified';
                const recipientName = form.querySelector(`input[name="waybills[${form.dataset.index}][recipient_name]"]`)?.value || 'Not specified';
                const fare = form.querySelector(`input[name="waybills[${form.dataset.index}][fare]"]`)?.value || '0';

                reviewHtml += `
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="font-medium text-gray-900 mb-2">{{ __('trips.waybill') }} ${index + 1}</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div>
                            <span class="font-medium text-gray-600">{{ __('trips.create.sender_name') }}:</span>
                            <span class="ml-2">${senderName}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-600">{{ __('trips.create.recipient_name') }}:</span>
                            <span class="ml-2">${recipientName}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-600">{{ __('trips.create.fare') }}:</span>
                            <span class="ml-2">${fare}</span>
                        </div>
                    </div>
                </div>
            `;
            });

            reviewHtml += `
                </div>
            </div>
        `;

            reviewContent.innerHTML = reviewHtml;
        }

        function initializeTomSelect() {
            // Initialize Tom Select for main selects
            document.querySelectorAll('.tom-select').forEach(function(el) {
                if (!el.tomselect) {
                    new TomSelect(el, {
                        create: false,
                        sortField: {
                            field: "text",
                            direction: "asc"
                        }
                    });
                }
            });
        }

        function addWaybillForm(existingWaybill = null) {
            const container = document.getElementById('waybills-container');
            const isExisting = existingWaybill !== null;
            const waybillData = existingWaybill || {};
            const firstItem = waybillData.items && waybillData.items[0] ? waybillData.items[0] : {};

            const waybillHtml = `
            <div class="waybill-form bg-white border-2 border-gray-200 rounded-xl p-6 mb-6 transform hover:scale-[1.02] transition-all duration-300" data-index="${waybillIndex}" ${isExisting ? `data-waybill-id="${waybillData.id}"` : ''}>
                ${isExisting ? `<input type="hidden" name="waybills[${waybillIndex}][id]" value="${waybillData.id}">` : ''}
                <div class="flex justify-between items-center mb-6">
                    <h4 class="text-xl font-semibold text-gray-900 flex items-center">
                        <span class="bg-purple-100 text-purple-800 text-sm font-medium px-3 py-1 rounded-full mr-3">
                            Waybill ${waybillIndex + 1}
                            ${isExisting && waybillData.bayan_waybill_id ? `<span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Bayan ID: ${waybillData.bayan_waybill_id}</span>` : ''}
                        </span>
                    </h4>
                    <button type="button" class="remove-waybill text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
                <div class="city-validation-error-container" style="display: none; margin-bottom: 1rem;">
                    <p class="error-message mt-1 text-sm text-red-600"></p>
                </div>

                <!-- Sender and Recipient Information -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                    <!-- Sender Information -->
                    <div class="space-y-4">
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                            <h5 class="font-semibold text-blue-900 mb-4 flex items-center">
                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                                </svg>
                                {{ __('trips.create.sender_info') }}
            </h5>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.sender_name') }}</label>
                                    <input type="text" name="waybills[${waybillIndex}][sender_name]" value="${waybillData.sender_name || ''}"
                                           class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.sender_phone') }}</label>
                                    <input type="text" name="waybills[${waybillIndex}][sender_phone]" value="${waybillData.sender_phone || ''}"
                                           class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.city') }}</label>
                                    <select name="waybills[${waybillIndex}][sender_city_id]"
                                            class="city-select-${waybillIndex}-sender w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                        <option value="">{{ __('trips.create.select_city') }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.address') }}</label>
                                    <textarea name="waybills[${waybillIndex}][sender_address]" rows="2"
                                              class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">${waybillData.sender_address || ''}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recipient Information -->
                    <div class="space-y-4">
                        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                            <h5 class="font-semibold text-green-900 mb-4 flex items-center">
                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                {{ __('trips.create.recipient_info') }}
            </h5>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.recipient_name') }}</label>
                                    <input type="text" name="waybills[${waybillIndex}][recipient_name]" value="${waybillData.recipient_name || ''}"
                                           class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.recipient_phone') }}</label>
                                    <input type="text" name="waybills[${waybillIndex}][recipient_phone]" value="${waybillData.recipient_phone || ''}"
                                           class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.city') }}</label>
                                    <select name="waybills[${waybillIndex}][recipient_city_id]"
                                            class="city-select-${waybillIndex}-recipient w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                        <option value="">{{ __('trips.create.select_city') }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.address') }}</label>
                                    <textarea name="waybills[${waybillIndex}][recipient_address]" rows="2"
                                              class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">${waybillData.recipient_address || ''}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipment Details and Payment Information -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Shipment Details -->
                    <div class="space-y-4">
                        <div class="bg-orange-50 p-4 rounded-lg border border-orange-200">
                            <h5 class="font-semibold text-orange-900 mb-4 flex items-center">
                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                {{ __('trips.create.shipment_details') }}
            </h5>
            <div class="space-y-3">
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.quantity') }}</label>
                                        <input type="number" name="waybills[${waybillIndex}][quantity]" value="${firstItem.quantity || ''}"
                                               class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.weight') }}</label>
                                        <input type="number" step="0.01" name="waybills[${waybillIndex}][weight]" value="${firstItem.weight || ''}"
                                               class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.unite') }}</label>
                                        <select name="waybills[${waybillIndex}][unite]"
                                               class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                            @foreach($unites as $unite)
            <option value="{{ $unite->id }}" ${firstItem.unit_id == {{ $unite->id }} ? 'selected' : ''}>
                                                    {{ $unite->{'name_'.$lang} }}
            </option>
@endforeach
            </select>
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.goods_type') }}</label>
                                    <select name="waybills[${waybillIndex}][good_type_id]"
                                            class="goods-select-${waybillIndex} w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                        <option value="">{{ __('trips.create.select_goods_type') }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.dimensions') }}</label>
                                    <input type="text" name="waybills[${waybillIndex}][dimensions]" value="${firstItem.dimensions || ''}"
                                           placeholder="{{ __('trips.create.dimensions_placeholder') }}"
                                           class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.item_price') }}</label>
                                        <input type="number" step="0.01" name="waybills[${waybillIndex}][price]" value="${firstItem.price || ''}"
                                               class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.item_number') }}</label>
                                        <input type="text" name="waybills[${waybillIndex}][item_number]" value="${firstItem.item_number || ''}"
                                               class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.dangerous_code') }}</label>
                                    <input type="text" name="waybills[${waybillIndex}][dangerous_code]" value="${firstItem.dangerous_code || ''}"
                                           placeholder="Optional"
                                           class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                </div>
                                <div class="flex items-center space-x-3 rtl:space-x-reverse">
                                    <input type="checkbox" name="waybills[${waybillIndex}][valid]" value="1" ${firstItem.valid !== false ? 'checked' : ''}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                    <label class="text-sm text-gray-700">{{ __('trips.create.item_valid') }}</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Information -->
                    <div class="space-y-4">
                        <div class="bg-emerald-50 p-4 rounded-lg border border-emerald-200">
                            <h5 class="font-semibold text-emerald-900 mb-4 flex items-center">
                                <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                                {{ __('trips.create.payment_info') }}
            </h5>
            <div class="space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.shipping_cost') }}</label>
                                        <input type="number" step="0.01" name="waybills[${waybillIndex}][fare]" value="${waybillData.fare || ''}"
                                               class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.extra_charges') }}</label>
                                        <input type="number" step="0.01" name="waybills[${waybillIndex}][extra_charges]" value="${waybillData.extra_charges || ''}"
                                               class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.payment_method') }}</label>
                                    <select name="waybills[${waybillIndex}][payment_method_id]"
                                            class="payment-select-${waybillIndex} w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                        <option value="">{{ __('trips.create.select_payment_method') }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('trips.create.payment_comment') }}</label>
                                    <textarea name="waybills[${waybillIndex}][payment_comment]" rows="2"
                                              class="w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">${waybillData.payment_comment || ''}</textarea>
                                </div>
                                <div class="space-y-2">
                                    <div class="flex items-center space-x-3 rtl:space-x-reverse">
                                        <input type="checkbox" name="waybills[${waybillIndex}][paid_by_sender]" value="1" ${waybillData.paid_by_sender ? 'checked' : ''}
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                        <label class="text-sm text-gray-700">{{ __('trips.create.paid_by_sender') }}</label>
                                    </div>
                                    <div class="flex items-center space-x-3 rtl:space-x-reverse">
                                        <input type="checkbox" name="waybills[${waybillIndex}][tradable]" value="1" ${waybillData.tradable ? 'checked' : ''}
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                        <label class="text-sm text-gray-700">{{ __('trips.create.tradable') }}</label>
                                    </div>
                                    <div class="flex items-center space-x-3 rtl:space-x-reverse">
                                        <input type="checkbox" name="waybills[${waybillIndex}][deliver_to_client]" value="1" ${waybillData.deliver_to_client !== false ? 'checked' : ''}
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                        <label class="text-sm text-gray-700">{{ __('trips.create.deliver_to_client') }}</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

            container.insertAdjacentHTML('beforeend', waybillHtml);

            // Initialize Tom Select for the new waybill form
            initializeWaybillTomSelect(waybillIndex, waybillData, firstItem);

            waybillIndex++;

            // Add event listener for remove button
            const removeButtons = container.querySelectorAll('.remove-waybill');
            removeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    if (container.children.length > 1) {
                        this.closest('.waybill-form').remove();
                    } else {
                        alert('{{ __('trips.validation.at_least_one_waybill_required') }}');
                    }
                });
            });
        }

        function validateWaybillCities(waybillForm) {
            if (!waybillForm) return true;

            const index = waybillForm.dataset.index;

            // Get the Tom Select instances or the original select elements
            const senderSelectElement = waybillForm.querySelector(`select[name="waybills[${index}][sender_city_id]"]`);
            const recipientSelectElement = waybillForm.querySelector(`select[name="waybills[${index}][recipient_city_id]"]`);

            let senderCityId, recipientCityId;

            // Get values from Tom Select instances if they exist, otherwise from original elements
            if (senderSelectElement?.tomselect) {
                senderCityId = senderSelectElement.tomselect.getValue();
            } else {
                senderCityId = senderSelectElement?.value;
            }

            if (recipientSelectElement?.tomselect) {
                recipientCityId = recipientSelectElement.tomselect.getValue();
            } else {
                recipientCityId = recipientSelectElement?.value;
            }

            console.log('Validating cities - TomSelect:', {
                senderCityId,
                recipientCityId,
                senderHasTomSelect: !!senderSelectElement?.tomselect,
                recipientHasTomSelect: !!recipientSelectElement?.tomselect
            });

            // If either city is empty, don't validate country codes (required validation will catch this)
            if (!senderCityId || !recipientCityId) {
                console.log('One or both cities empty - skipping country validation');
                clearWaybillCityError(waybillForm);
                return true;
            }

            // If cities are the same, it's always valid (domestic shipment)
            if (senderCityId === recipientCityId) {
                console.log('Same city - valid');
                clearWaybillCityError(waybillForm);
                return true;
            }

            // Validate different cities for country codes
            const senderCity = cities.find(c => c.id == senderCityId);
            const recipientCity = cities.find(c => c.id == recipientCityId);

            console.log('Found cities:', { senderCity, recipientCity });

            if (senderCity && recipientCity) {
                const senderIsSA = senderCity.country_code === 'SA';
                const recipientIsSA = recipientCity.country_code === 'SA';

                console.log('Country codes:', {
                    senderIsSA,
                    recipientIsSA,
                    senderCountry: senderCity.country_code,
                    recipientCountry: recipientCity.country_code
                });

                if (!senderIsSA && !recipientIsSA) {
                    console.log('Both cities not from SA - invalid');
                    showWaybillCityError(waybillForm);
                    return false;
                } else {
                    console.log('At least one city from SA - valid');
                    clearWaybillCityError(waybillForm);
                    return true;
                }
            }

            console.log('Default case - valid');
            return true;
        }

        function initializeWaybillTomSelect(index, waybillData = {}, itemData = {}) {
            // Initialize city selects
            const senderCitySelectElement = document.querySelector(`.city-select-${index}-sender`);
            const recipientCitySelectElement = document.querySelector(`.city-select-${index}-recipient`);

            if (!senderCitySelectElement || !recipientCitySelectElement) return;

            const senderCitySelect = new TomSelect(senderCitySelectElement, {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                },
                searchField: ['text'],
                render: {
                    option: function(data, escape) {
                        return '<div><span class="font-medium">' + escape(data.text) + '</span><br><small class="text-gray-500">' + escape(data.country_code) + '</small></div>';
                    }
                },
                onInitialize: function() {
                    // Add cities to selects after initialization
                    cities.forEach(city => {
                        const option = {
                            value: city.id,
                            text: city.{{ app()->getLocale() }}_name,
                            country_code: city.country_code
                        };
                        this.addOption(option);
                    });
                }
            });

            const recipientCitySelect = new TomSelect(recipientCitySelectElement, {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                },
                searchField: ['text'],
                render: {
                    option: function(data, escape) {
                        return '<div><span class="font-medium">' + escape(data.text) + '</span><br><small class="text-gray-500">' + escape(data.country_code) + '</small></div>';
                    }
                },
                onInitialize: function() {
                    // Add cities to selects after initialization
                    cities.forEach(city => {
                        const option = {
                            value: city.id,
                            text: city.{{ app()->getLocale() }}_name,
                            country_code: city.country_code
                        };
                        this.addOption(option);
                    });
                }
            });

            // Initialize goods type select
            const goodsSelect = new TomSelect(`.goods-select-${index}`, {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });

            goodTypes.forEach(goodType => {
                goodsSelect.addOption({
                    value: goodType.id,
                    text: goodType.name_{{ app()->getLocale() }}
                });
            });

            // Initialize payment method select
            const paymentSelect = new TomSelect(`.payment-select-${index}`, {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });

            paymentMethods.forEach(method => {
                paymentSelect.addOption({
                    value: method.id,
                    text: method.name_{{ app()->getLocale() }}
                });
            });

            // Set selected values if editing
            if (waybillData.sender_city_id) {
                senderCitySelect.setValue(waybillData.sender_city_id);
            }
            if (waybillData.recipient_city_id) {
                recipientCitySelect.setValue(waybillData.recipient_city_id);
            }
            if (itemData.good_type_id) {
                goodsSelect.setValue(itemData.good_type_id);
            }
            if (waybillData.payment_method_id) {
                paymentSelect.setValue(waybillData.payment_method_id);
            }

            // Add event listeners for real-time validation
            const debouncedValidation = debounce(() => {
                validateWaybillCities(document.querySelector(`.waybill-form[data-index="${index}"]`));
            }, 300);

            senderCitySelect.on('change', function(value) {
                console.log('Sender TomSelect changed to:', value);
                const waybillForm = document.querySelector(`.waybill-form[data-index="${index}"]`);
                clearWaybillCityError(waybillForm);
                clearFieldError(senderCitySelectElement);
                debouncedValidation();
            });

            recipientCitySelect.on('change', function(value) {
                console.log('Recipient TomSelect changed to:', value);
                const waybillForm = document.querySelector(`.waybill-form[data-index="${index}"]`);
                clearWaybillCityError(waybillForm);
                clearFieldError(recipientCitySelectElement);
                debouncedValidation();
            });

            // Store TomSelect instances for cleanup if needed
            tomSelectInstances.push(senderCitySelect, recipientCitySelect, goodsSelect, paymentSelect);
        }
    </script>
@endsection
