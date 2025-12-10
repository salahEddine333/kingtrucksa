@extends('layouts.app')
@php
    $lang = app()->getLocale() === 'ar' ? 'arabic' : 'english';
    $item = $waybill->items->first();
@endphp
@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 via-purple-700 to-indigo-700 px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">{{ __('waybills.edit_waybill') }}</h1>
                        <p class="text-purple-100">{{ __('waybills.edit_transportation_waybill') }}</p>
                    </div>
                    <a href="{{ route('waybills.show', $waybill) }}"
                       class="inline-flex items-center px-6 py-3 bg-white text-purple-600 font-semibold rounded-xl hover:bg-purple-50 transition-all duration-200 shadow-lg mt-4 sm:mt-0">
                        <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        {{ __('common.back') }}
                    </a>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('waybills.update', $waybill) }}" method="POST" class="p-8 space-y-8">
                @csrf
                @method('PUT')

                <!-- Trip Information (Read-only) -->
                <div class="bg-purple-50 rounded-xl p-6 border border-purple-200">
                    <h3 class="text-lg font-semibold text-purple-900 mb-6 flex items-center">
                        <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        {{ __('waybills.trip_information') }}
                    </h3>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">{{ __('waybills.trip') }}:
                                    <span class="font-medium text-gray-900">{{ __('waybills.trip') }} #{{ $waybill->trip->bayan_trip_id ?? $waybill->trip->id }}</span>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">{{ __('waybills.driver') }}:
                                    <span class="font-medium text-gray-900">{{ $waybill->trip->driver->name ?? __('waybills.not_specified') }}</span>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">{{ __('waybills.vehicle') }}:
                                    <span class="font-medium text-gray-900">{{ $waybill->trip->vehicle->plate_number ?? __('waybills.not_specified') }}</span>
                                </p>
                            </div>
                        </div>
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
                                <input type="text" name="sender_name" id="sender_name"
                                       value="{{ old('sender_name', $waybill->sender_name) }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('sender_name') border-red-500 @enderror">
                                @error('sender_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="sender_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('waybills.sender_phone') }} <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="sender_phone" id="sender_phone"
                                       value="{{ old('sender_phone', $waybill->sender_phone) }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('sender_phone') border-red-500 @enderror">
                                @error('sender_phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('waybills.city') }}</label>
                                <select name="sender_city_id"
                                        class="tom-select city-select-sender w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition duration-200 @error('sender_city_id') border-red-500 @enderror">
                                    <option value="">{{ __('waybills.select_city') }}</option>
                                </select>
                                @error('sender_city_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="sender_address" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.sender_address') }}</label>
                                <textarea name="sender_address" id="sender_address" rows="3"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">{{ old('sender_address', $waybill->sender_address) }}</textarea>
                            </div>

                            <div>
                                <label for="sender_notes" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.sender_notes') }}</label>
                                <textarea name="sender_notes" id="sender_notes" rows="2"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">{{ old('sender_notes', $waybill->sender_notes) }}</textarea>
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
                                <input type="text" name="recipient_name" id="recipient_name"
                                       value="{{ old('recipient_name', $waybill->recipient_name) }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 @error('recipient_name') border-red-500 @enderror">
                                @error('recipient_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="recipient_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('waybills.recipient_phone') }} <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="recipient_phone" id="recipient_phone"
                                       value="{{ old('recipient_phone', $waybill->recipient_phone) }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 @error('recipient_phone') border-red-500 @enderror">
                                @error('recipient_phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('waybills.city') }}</label>
                                <select name="recipient_city_id"
                                        class="tom-select city-select-recipient w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 transition duration-200 @error('recipient_city_id') border-red-500 @enderror">
                                    <option value="">{{ __('waybills.select_city') }}</option>
                                </select>
                                @error('recipient_city_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="recipient_address" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.recipient_address') }}</label>
                                <textarea name="recipient_address" id="recipient_address" rows="3"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">{{ old('recipient_address', $waybill->recipient_address) }}</textarea>
                            </div>

                            <div>
                                <label for="recipient_notes" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.recipient_notes') }}</label>
                                <textarea name="recipient_notes" id="recipient_notes" rows="2"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">{{ old('recipient_notes', $waybill->recipient_notes) }}</textarea>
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
                                    <input type="number" name="quantity" id="quantity"
                                           value="{{ old('quantity', $item->quantity) }}" min="1"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('quantity') border-red-500 @enderror">
                                    @error('quantity')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="weight" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.weight_kg') }}</label>
                                    <input type="number" step="0.01" name="weight" id="weight"
                                           value="{{ old('weight', $item->weight) }}" min="0"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('weight') border-red-500 @enderror">
                                    @error('weight')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.unite') }}</label>
                                    <select name="unite"
                                            class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('unite') border-red-500 @enderror">
                                        @foreach($unites as $unite)
                                            <option value="{{ $unite->id }}" {{ $unite->id == $item->unit_id ? 'selected' : '' }}>
                                                {{ $unite->{'name_'.$lang} }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('waybills.goods_type') }}</label>
                                <select name="good_type_id"
                                        class="goods-select tom-select w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 transition duration-200">
                                    <option value="">{{ __('waybills.select_goods_type') }}</option>
                                </select>
                            </div>

                            <div>
                                <label for="dimensions" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.dimensions') }}</label>
                                <input type="text" name="dimensions" id="dimensions"
                                       value="{{ old('dimensions', $item->dimensions) }}"
                                       placeholder="{{ __('waybills.dimensions_example') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                            </div>

                            <div class="grid grid-cols-3 gap-4">
                                <div>
                                    <label for="item_number" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.item_number') }}</label>
                                    <input type="text" name="item_number" id="item_number"
                                           value="{{ old('item_number', $item->item_number) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                                </div>

                                <div>
                                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.item_value_sar') }}</label>
                                    <input type="number" step="0.01" name="price" id="price"
                                           value="{{ old('price', $item->price) }}" min="0"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                                </div>

                                <div>
                                    <label for="dangerous_code" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.dangerous_code') }}</label>
                                    <input type="text" name="dangerous_code" id="dangerous_code"
                                           value="{{ old('dangerous_code', $item->dangerous_code) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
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
                            <div>
                                <label for="fare" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('waybills.shipping_cost_sar') }} <span class="text-red-500">*</span>
                                </label>
                                <input type="number" step="0.01" name="fare" id="fare"
                                       value="{{ old('fare', $waybill->fare) }}" min="0" required
                                       class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 @error('fare') border-red-500 @enderror">
                                @error('fare')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('waybills.payment_method') }}</label>
                                <select name="payment_method_id"
                                        class="payment-select tom-select w-full px-3 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 transition duration-200 @error('payment_method_id') border-red-500 @enderror">
                                    <option value="">{{ __('waybills.select_payment_method') }}</option>
                                </select>
                                @error('payment_method_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="extra_charges" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.extra_charges') }}</label>
                                <input type="text" name="extra_charges" id="extra_charges"
                                       value="{{ old('extra_charges', $waybill->extra_charges) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200">
                            </div>

                            <div>
                                <label for="payment_comment" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.payment_comment') }}</label>
                                <textarea name="payment_comment" id="payment_comment" rows="3"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200">{{ old('payment_comment', $waybill->payment_comment) }}</textarea>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center">
                                    <input type="checkbox" name="paid_by_sender" id="paid_by_sender" value="1"
                                           {{ old('paid_by_sender', $waybill->paid_by_sender) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}">
                                    <label for="paid_by_sender" class="text-sm font-medium text-gray-700">{{ __('waybills.paid_by_sender') }}</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" name="tradable" id="tradable" value="1"
                                           {{ old('tradable', $waybill->tradable) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}">
                                    <label for="tradable" class="text-sm font-medium text-gray-700">{{ __('waybills.tradable') }}</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex flex-col sm:flex-row sm:justify-end space-y-3 sm:space-y-0 sm:space-x-4 rtl:space-x-reverse pt-6 border-t border-gray-200">
                    <a href="{{ route('waybills.show', $waybill) }}"
                       class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition-all duration-200 font-medium text-center">
                        {{ __('common.cancel') }}
                    </a>
                    <button type="submit"
                            class="px-6 py-3 bg-purple-600 text-white rounded-xl hover:bg-purple-700 hover:scale-105 transition-all duration-200 font-semibold shadow-lg flex items-center justify-center">
                        <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ __('waybills.update_waybill_btn') }}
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
        // Data for Tom Select (these would need to be passed from the controller)
        const cities = @json($cities ?? []);
        const goodTypes = @json($goodTypes ?? []);
        const paymentMethods = @json($paymentMethods ?? []);

        // Current waybill data for pre-selection
        const currentWaybill = {
            sender_city_id: {{ $waybill->sender_city_id ?? 'null' }},
            recipient_city_id: {{ $waybill->recipient_city_id ?? 'null' }},
            good_type_id: {{ $item->good_type_id ?? 'null' }},
            payment_method_id: {{ $waybill->payment_method_id ?? 'null' }}
        };

        document.addEventListener('DOMContentLoaded', function() {
            initializeWaybillTomSelect();
        });

        function initializeWaybillTomSelect() {
            const locale = '{{ app()->getLocale() }}';

            // Initialize city selects
            const senderCitySelect = new TomSelect(`.city-select-sender`, {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                },
                searchField: ['text'],
                render: {
                    option: function(data, escape) {
                        return '<div><span class="font-medium">' + escape(data.text) + '</span></div>';
                    }
                }
            });

            const recipientCitySelect = new TomSelect(`.city-select-recipient`, {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                },
                searchField: ['text'],
                render: {
                    option: function(data, escape) {
                        return '<div><span class="font-medium">' + escape(data.text) + '</span></div>';
                    }
                }
            });

            // Add cities to selects
            cities.forEach(city => {
                const cityName = city.name_{{ app()->getLocale() }};
                const option = {
                    value: city.id,
                    text: cityName
                };
                senderCitySelect.addOption(option);
                recipientCitySelect.addOption(option);
            });

            // Set current values
            if (currentWaybill.sender_city_id) {
                senderCitySelect.setValue(currentWaybill.sender_city_id);
            }
            if (currentWaybill.recipient_city_id) {
                recipientCitySelect.setValue(currentWaybill.recipient_city_id);
            }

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

            if (currentWaybill.good_type_id) {
                goodsSelect.setValue(currentWaybill.good_type_id);
            }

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

            if (currentWaybill.payment_method_id) {
                paymentSelect.setValue(currentWaybill.payment_method_id);
            }
        }
    </script>
@endsection
