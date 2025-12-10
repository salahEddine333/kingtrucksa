@extends('layouts.app')
@php
    $lang = app()->getLocale() === 'ar' ? 'arabic' : 'english';
@endphp
@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 via-purple-700 to-indigo-700 px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">{{ __('waybills.create_waybill') }}</h1>
                        <p class="text-purple-100">{{ __('waybills.create_new_waybill') }}</p>
                    </div>
                    <a href="{{ route('waybills.index') }}"
                       class="inline-flex items-center px-6 py-3 bg-white text-purple-600 font-semibold rounded-xl hover:bg-purple-50 transition-all duration-200 shadow-lg mt-4 sm:mt-0">
                        <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        {{ __('common.back') }}
                    </a>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('waybills.store') }}" method="POST" class="p-8 space-y-8">
                @csrf

                <!-- Trip Selection -->
                <div class="bg-purple-50 rounded-xl p-6 border border-purple-200">
                    <h3 class="text-lg font-semibold text-purple-900 mb-6 flex items-center">
                        <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        {{ __('waybills.trip_selection') }}
                    </h3>

                    <div>
                        <label for="trip_id" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('waybills.trip') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="trip_id" id="trip_id" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 @error('trip_id') border-red-500 @enderror">
                            <option value="">{{ __('waybills.select_trip') }}</option>
                            @foreach($trips ?? [] as $trip)
                                <option value="{{ $trip->id }}" {{ old('trip_id') == $trip->id ? 'selected' : '' }}>
                                    {{ __('waybills.trip_number') }} #{{ $trip->id }} - {{ $trip->expected_delivery_date->format('Y-m-d') }}
                                </option>
                            @endforeach
                        </select>
                        @error('trip_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Sender and Recipient Information -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Sender Information -->
                    <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
                        <h3 class="text-lg font-semibold text-blue-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                            </svg>
                            {{ __('waybills.sender_information') }}
                        </h3>

                        <div class="space-y-4">
                            <div>
                                <label for="sender_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('waybills.sender_name') }} <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="sender_name" id="sender_name" value="{{ old('sender_name') }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('sender_name') border-red-500 @enderror">
                                @error('sender_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="sender_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('waybills.sender_phone') }} <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="sender_phone" id="sender_phone" value="{{ old('sender_phone') }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('sender_phone') border-red-500 @enderror">
                                @error('sender_phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('waybills.city') }}</label>
                                <select name="sender_city_id"
                                        class="tom-select city-select-sender w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                    <option value="">{{ __('waybills.select_city') }}</option>
                                </select>
                            </div>

                            <div>
                                <label for="sender_address" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.sender_address') }}</label>
                                <textarea name="sender_address" id="sender_address" rows="3"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('sender_address') border-red-500 @enderror">{{ old('sender_address') }}</textarea>
                                @error('sender_address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Recipient Information -->
                    <div class="bg-green-50 rounded-xl p-6 border border-green-200">
                        <h3 class="text-lg font-semibold text-green-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            {{ __('waybills.recipient_information') }}
                        </h3>

                        <div class="space-y-4">
                            <div>
                                <label for="recipient_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('waybills.recipient_name') }} <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="recipient_name" id="recipient_name" value="{{ old('recipient_name') }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 @error('recipient_name') border-red-500 @enderror">
                                @error('recipient_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="recipient_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('waybills.recipient_phone') }} <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="recipient_phone" id="recipient_phone" value="{{ old('recipient_phone') }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 @error('recipient_phone') border-red-500 @enderror">
                                @error('recipient_phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('waybills.city') }}</label>
                                <select name="recipient_city_id"
                                        class="tom-select city-select-recipient w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                    <option value="">{{ __('waybills.select_city') }}</option>
                                </select>
                            </div>

                            <div>
                                <label for="recipient_address" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.recipient_address') }}</label>
                                <textarea name="recipient_address" id="recipient_address" rows="3"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 @error('recipient_address') border-red-500 @enderror">{{ old('recipient_address') }}</textarea>
                                @error('recipient_address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item Details and Payment Information -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Item Details -->
                    <div class="bg-orange-50 rounded-xl p-6 border border-orange-200">
                        <h3 class="text-lg font-semibold text-orange-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            {{ __('waybills.item_details') }}
                        </h3>

                        <div class="space-y-4">
                            <div class="grid grid-cols-3 gap-4">
                                <div>
                                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.quantity') }}</label>
                                    <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('quantity') border-red-500 @enderror">
                                    @error('quantity')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="weight" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.weight_kg') }}</label>
                                    <input type="number" step="0.01" name="weight" id="weight" value="{{ old('weight') }}"
                                           class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('weight') border-red-500 @enderror">
                                    @error('weight')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.unite') }}</label>
                                    <select name="unite"
                                            class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('unite') border-red-500 @enderror">
                                        @foreach($unites as $unite)
                                            <option value="{{ $unite->id }}" {{ $unite->id == 2 ? 'selected' : '' }}>
                                                {{ $unite->{'name_'.$lang} }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('waybills.goods_type') }}</label>
                                <select name="good_type_id"
                                        class="goods-select tom-select w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                    <option value="">{{ __('waybills.select_goods_type') }}</option>
                                </select>
                            </div>

                            <div>
                                <label for="dimensions" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.dimensions') }}</label>
                                <input type="text" name="dimensions" id="dimensions" value="{{ old('dimensions') }}"
                                       placeholder="{{ __('waybills.dimensions_example') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('dimensions') border-red-500 @enderror">
                                @error('dimensions')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-3 gap-4">
                                <div>
                                    <label for="item_number" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.item_number') }}</label>
                                    <input type="text" name="item_number" id="item_number" value="{{ old('item_number') }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('item_number') border-red-500 @enderror">
                                    @error('item_number')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.price') }}</label>
                                    <input type="text" name="price" id="price" value="{{ old('price') }}"
                                           class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('price') border-red-500 @enderror">
                                    @error('price')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="dangerous_code" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.dangerous_code') }}</label>
                                    <input type="text" name="dangerous_code" id="dangerous_code" value="{{ old('dangerous_code') }}"
                                           placeholder="{{ __('waybills.dangerous_code_example') }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('dangerous_code') border-red-500 @enderror">
                                    @error('dangerous_code')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Information -->
                    <div class="bg-emerald-50 rounded-xl p-6 border border-emerald-200">
                        <h3 class="text-lg font-semibold text-emerald-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                            {{ __('waybills.payment_information') }}
                        </h3>

                        <div class="space-y-4">
                            <div class="grid grid-cols-3 gap-4">
                                <div>
                                    <label for="shipping_cost" class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ __('waybills.shipping_cost_sar') }} <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" step="0.01" name="shipping_cost" id="shipping_cost" value="{{ old('shipping_cost') }}" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 @error('shipping_cost') border-red-500 @enderror">
                                    @error('shipping_cost')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="extra_charges" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.extra_charges') }}</label>
                                    <input type="number" step="0.01" name="extra_charges" id="extra_charges" value="{{ old('extra_charges', 0) }}"
                                           class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 @error('extra_charges') border-red-500 @enderror">
                                    @error('extra_charges')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="fare" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.fare') }}</label>
                                    <input type="number" step="0.01" name="fare" id="fare" value="{{ old('fare') }}"
                                           class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 @error('extra_charges') border-red-500 @enderror">
                                    @error('fare')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('waybills.payment_method') }}</label>
                                <select name="payment_method_id"
                                        class="payment-select tom-select w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200">
                                    <option value="">{{ __('waybills.select_payment_method') }}</option>
                                </select>
                            </div>

                            <div>
                                <label for="payment_comment" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.payment_comment') }}</label>
                                <textarea name="payment_comment" id="payment_comment" rows="3"
                                          class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 @error('payment_comment') border-red-500 @enderror">{{ old('payment_comment') }}</textarea>
                                @error('payment_comment')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center">
                                    <input type="checkbox" name="paid_by_sender" id="paid_by_sender" value="1" {{ old('paid_by_sender') ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}">
                                    <label for="paid_by_sender" class="text-sm font-medium text-gray-700">{{ __('waybills.paid_by_sender') }}</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" name="tradable" id="tradable" value="1" {{ old('tradable') ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}">
                                    <label for="tradable" class="text-sm font-medium text-gray-700">{{ __('waybills.tradable') }}</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex flex-col sm:flex-row sm:justify-end space-y-3 sm:space-y-0 sm:space-x-4 rtl:space-x-reverse pt-6 border-t border-gray-200">
                    <a href="{{ route('waybills.index') }}"
                       class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition-all duration-200 font-medium text-center">
                        {{ __('common.cancel') }}
                    </a>
                    <button type="submit"
                            class="px-6 py-3 bg-purple-600 text-white rounded-xl hover:bg-purple-700 hover:scale-105 transition-all duration-200 font-semibold shadow-lg flex items-center justify-center">
                        <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ __('waybills.create_waybill_btn') }}
                    </button>
                </div>
            </form>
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
    </style>

    <script>
        // Cities data for Tom Select
        const cities = @json($cities ?? []);
        const goodTypes = @json($goodTypes ?? []);
        const paymentMethods = @json($paymentMethods ?? []);
        document.addEventListener('DOMContentLoaded', function() {
            initializeTomSelect();
        });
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

        initializeWaybillTomSelect();


        function initializeWaybillTomSelect() {
            // Initialize city selects
            const senderCitySelect = new TomSelect(`.city-select-sender`, {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                },
                searchField: ['text', 'region'],
                render: {
                    option: function(data, escape) {
                        return '<div><span class="font-medium">' + escape(data.text) + '</span><br><small class="text-gray-500">' + escape(data.region) + '</small></div>';
                    }
                }
            });

            const recipientCitySelect = new TomSelect(`.city-select-recipient`, {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                },
                searchField: ['text', 'region'],
                render: {
                    option: function(data, escape) {
                        return '<div><span class="font-medium">' + escape(data.text) + '</span><br><small class="text-gray-500">' + escape(data.region) + '</small></div>';
                    }
                }
            });

            // Add cities to selects
            cities.forEach(city => {
                const option = {
                    value: city.id,
                    text: city.name_{{ app()->getLocale() }},
                    region: city.region ? city.region.name_{{ $lang }} : ''
                };
                senderCitySelect.addOption(option);
                recipientCitySelect.addOption(option);
            });

            // Initialize goods type select
            const goodsSelect = new TomSelect(`.goods-select`, {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });

            goodTypes.forEach(goodType => {
                goodsSelect.addOption({
                    value: goodType.id,
                    text: goodType.name_{{ $lang }}
                });
            });

            // Initialize payment method select
            const paymentSelect = new TomSelect(`.payment-select`, {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });

            paymentMethods.forEach(method => {
                paymentSelect.addOption({
                    value: method.id,
                    text: method.name_{{ $lang }}
                });
            });
        }

    </script>
@endsection
