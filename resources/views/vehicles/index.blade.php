@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-green-600 via-emerald-600 to-teal-600 px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">{{ __('admin.vehicles_management') }}</h1>
                        <p class="text-green-100">{{ __('admin.manage_all_vehicles') }}</p>
                    </div>
                    @if(auth()->user()->user_type === 'company' || (auth()->user()->user_type === 'individual' && $vehicles->count() === 0))
                        <div class="mt-4 sm:mt-0">
                            <a href="{{ route('vehicles.create') }}"
                               class="inline-flex items-center px-6 py-3 bg-white text-green-600 font-semibold rounded-xl hover:bg-green-50 hover:scale-105 transition-all duration-200 shadow-lg">
                                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                {{ __('admin.add_new_vehicle') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="bg-gray-50 px-8 py-6 border-b border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2v0a2 2 0 01-2 2H8a2 2 0 01-2-2v0a2 2 0 01-2-2V9a2 2 0 012-2h2z"></path>
                                </svg>
                            </div>
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                                <p class="text-sm font-medium text-gray-600">{{ __('transport.total_documents') }}</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $vehicles->count() }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                                <p class="text-sm font-medium text-gray-600">{{ __('subscription_plans.vehicles_count') }}</p>
                                <p class="text-2xl font-bold text-gray-900">
                                    @if(auth()->user()->plan && auth()->user()->plan->max_vehicles)
                                        {{ auth()->user()->plan->max_vehicles }}
                                    @else
                                        {{ __('common.unlimited') }}
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </div>
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                                <p class="text-sm font-medium text-gray-600">{{ __('common.add') }} {{ __('common.total') }}</p>
                                <p class="text-2xl font-bold text-gray-900">
                                    {{ auth()->user()->canAddMoreVehicles() ? __('common.yes') : __('common.no') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vehicles Mobile Cards View (Hidden on Desktop) -->
            <div class="md:hidden p-6 space-y-4">
                @forelse($vehicles as $vehicle)
                    <div class="bg-white border-2 border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 p-4">
                        <div class="flex flex-col space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">{{ __('admin.plate_number') }}</p>
                                    <p class="text-lg font-bold text-gray-900 bg-blue-50 px-2 py-1 rounded inline-block mt-1">
                                        {{ $vehicle->plate_number }} {{ $vehicle->plate_right_letter }}{{ $vehicle->plate_middle_letter }}{{ $vehicle->plate_left_letter }}
                                    </p>
                                </div>
                            </div>

                            <div class="border-t border-gray-200 pt-3">
                                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide mb-2">{{ __('admin.assigned_driver') }}</p>
                                <div class="flex items-center space-x-2 rtl:space-x-reverse">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $vehicle->driver->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $vehicle->driver->driver_phone }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-gray-200 pt-3 flex gap-2 flex-wrap">
                                <button type="button" onclick="openQuickTripModal({{ $vehicle->id }})"
                                        class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-emerald-100 text-emerald-700 rounded-lg hover:bg-emerald-200 transition-colors duration-150 text-xs font-semibold">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    {{ __('messages.quick_trip') }}
                                </button>
                                <a href="{{ route('vehicles.edit', $vehicle) }}"
                                   class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors duration-150 text-xs font-semibold">
                                    {{ __('common.edit') }}
                                </a>
                                <form method="POST" action="{{ route('vehicles.destroy', $vehicle) }}" class="flex-1"
                                      onsubmit="return confirm('{{ __('common.confirm_delete') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors duration-150 text-xs font-semibold">
                                        {{ __('common.delete') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-gray-50 rounded-lg p-8 text-center">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2v0a2 2 0 01-2 2H8a2 2 0 01-2-2v0a2 2 0 01-2-2V9a2 2 0 012-2h2z"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('admin.no_vehicles_found') }}</h3>
                        <p class="text-gray-500 mb-4">{{ __('common.no_data_found') }}</p>
                    </div>
                @endforelse
            </div>

            <!-- Vehicles Table (Hidden on Mobile) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('admin.plate_number') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('admin.plate_type') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('admin.vehicle_type') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('admin.vehicle_model') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('admin.assigned_driver') }}
                        </th>
                        <th scope="col" class="relative px-8 py-4">
                            <span class="sr-only">{{ __('admin.actions') }}</span>
                        </th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($vehicles as $vehicle)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-8 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-gray-900 bg-blue-50 px-3 py-2 rounded-lg border-2 border-blue-200">
                                    {{ $vehicle->plate_number }} {{ $vehicle->plate_right_letter }}{{ $vehicle->plate_middle_letter }}{{ $vehicle->plate_left_letter }}
                                </div>
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    {{ $vehicle->plateType->{'name_' . app()->getLocale()} ?? __('common.not_specified') }}
                                </span>
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $vehicle->vehicle_type ?? __('common.not_specified') }}
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $vehicle->vehicle_model ?? __('common.not_specified') }}
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $vehicle->driver->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $vehicle->driver->driver_phone }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-sm font-medium">
                                <div class="flex items-center space-x-2 rtl:space-x-reverse flex-wrap gap-2">
                                    <button type="button" onclick="openQuickTripModal({{ $vehicle->id }})"
                                            class="inline-flex items-center px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg hover:bg-emerald-200 transition-colors duration-150 text-xs font-semibold">
                                        <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        {{ __('messages.quick_trip') }}
                                    </button>
                                    <a href="{{ route('vehicles.show', $vehicle) }}"
                                       class="text-blue-600 hover:text-blue-800 font-medium transition-colors duration-150">
                                        {{ __('common.view') }}
                                    </a>
                                    <a href="{{ route('vehicles.edit', $vehicle) }}"
                                       class="text-green-600 hover:text-green-800 font-medium transition-colors duration-150">
                                        {{ __('common.edit') }}
                                    </a>
                                    <form method="POST" action="{{ route('vehicles.destroy', $vehicle) }}" class="inline"
                                          onsubmit="return confirm('{{ __('common.confirm_delete') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium transition-colors duration-150">
                                            {{ __('common.delete') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-8 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2v0a2 2 0 01-2 2H8a2 2 0 01-2-2v0a2 2 0 01-2-2V9a2 2 0 012-2h2z"></path>
                                    </svg>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('admin.no_vehicles_found') }}</h3>
                                    <p class="text-gray-500 mb-4">{{ __('common.no_data_found') }}</p>
                                    @if(auth()->user()->user_type === 'company' || (auth()->user()->user_type === 'individual' && $vehicles->count() === 0))
                                        <a href="{{ route('vehicles.create') }}"
                                           class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors">
                                            {{ __('admin.add_new_vehicle') }}
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="quickTripModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4 transition-opacity duration-200">
        <div class="bg-white rounded-2xl shadow-xl max-w-2xl w-full max-h-[85vh] overflow-y-auto transition-transform duration-300 scale-100">
            <div class="sticky top-0 bg-gradient-to-r from-green-600 via-emerald-600 to-teal-600 px-6 py-4 flex justify-between items-center">
                <h2 class="text-xl font-bold text-white">{{ __('messages.quick_trip') }}</h2>
                <button type="button" onclick="closeQuickTripModal()" class="text-white hover:text-gray-200 transition-colors p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="quickTripForm" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" id="vehicleId" name="vehicle_id">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('trips.create.city') }} ({{ __('trips.create.sender_info') }}) <span class="text-red-500">*</span>
                        </label>
                        <select name="sender_city_id" id="senderCityId" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">{{ __('common.select') }}</option>
                        </select>
                        <span class="text-red-500 text-xs hidden" id="senderCityIdError"></span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('trips.create.city') }} ({{ __('trips.create.recipient_info') }}) <span class="text-red-500">*</span>
                        </label>
                        <select name="recipient_city_id" id="recipientCityId" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">{{ __('common.select') }}</option>
                        </select>
                        <span class="text-red-500 text-xs hidden" id="recipientCityIdError"></span>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 mb-3">{{ __('waybills.item_details') }}</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('trips.create.unite') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="unit_id" id="unitId" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">{{ __('common.select') }}</option>
                            </select>
                            <span class="text-red-500 text-xs hidden" id="unitIdError"></span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('trips.create.goods_type') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="good_type_id" id="goodTypeId" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">{{ __('common.select') }}</option>
                            </select>
                            <span class="text-red-500 text-xs hidden" id="goodTypeIdError"></span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('trips.create.quantity') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="quantity" id="quantity" step="0.1" min="0.1" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                   placeholder="0.00">
                            <span class="text-red-500 text-xs hidden" id="quantityError"></span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('trips.create.weight') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="weight" id="weight" step="0.1" min="0" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                   placeholder="0.00">
                            <span class="text-red-500 text-xs hidden" id="weightError"></span>
                        </div>

                    </div>
                </div>

                <div class="flex gap-3 justify-end pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeQuickTripModal()"
                            class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                        {{ __('common.cancel') }}
                    </button>
                    <button type="submit"
                            class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium">
                        {{ __('trips.create.create_trip') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const citiesData = @json($cities);
        const unitsData = @json($units);
        const goodTypesData = @json($goodTypes);
        const locale = '{{ app()->getLocale() }}';
        let isSubmitting = false;

        function showSuccessMessage(message = '{{ __("messages.trip_created_successfully") }}') {
            const successDiv = document.createElement('div');
            successDiv.className = 'fixed top-4 right-4 bg-green-50 border border-green-200 rounded-lg shadow-lg p-4 max-w-sm z-50 animate-fade-in-down';
            successDiv.innerHTML = `
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-green-800">${message}</p>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800 transition-colors p-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            `;
            document.body.appendChild(successDiv);

            setTimeout(() => {
                if (successDiv.parentElement) {
                    successDiv.style.animation = 'fadeOut 0.3s ease-out';
                    setTimeout(() => successDiv.remove(), 300);
                }
            }, 4000);
        }

        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeInDown {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            @keyframes fadeOut {
                from {
                    opacity: 1;
                }
                to {
                    opacity: 0;
                }
            }
            .animate-fade-in-down {
                animation: fadeInDown 0.3s ease-out;
            }
        `;
        document.head.appendChild(style);

        function openQuickTripModal(vehicleId) {
            const modal = document.getElementById('quickTripModal');
            document.getElementById('vehicleId').value = vehicleId;
            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                modal.querySelector('div:nth-child(2)').classList.remove('scale-100', 'opacity-0');
                populateSelects();
            });
        }

        function closeQuickTripModal() {
            const modal = document.getElementById('quickTripModal');
            document.getElementById('quickTripForm').reset();
            clearErrors();
            modal.classList.add('hidden');
            isSubmitting = false;
        }

        function populateSelects() {
            const senderSelect = document.getElementById('senderCityId');
            const recipientSelect = document.getElementById('recipientCityId');
            const unitSelect = document.getElementById('unitId');
            const goodTypeSelect = document.getElementById('goodTypeId');

            const selectOptions = '<option value="">{{ __("common.select") }}</option>';
            senderSelect.innerHTML = selectOptions;
            recipientSelect.innerHTML = selectOptions;
            unitSelect.innerHTML = selectOptions;
            goodTypeSelect.innerHTML = selectOptions;

            const senderFragment = document.createDocumentFragment();
            const recipientFragment = document.createDocumentFragment();

            // const cityFragment = document.createDocumentFragment();
            citiesData.forEach(city => {
                const option = document.createElement('option');
                option.value = city.id;
                option.textContent = city.name;
                senderFragment.appendChild(option.cloneNode(true));
                recipientFragment.appendChild(option.cloneNode(true));
            });
            senderSelect.appendChild(senderFragment);
            recipientSelect.appendChild(recipientFragment);

            unitsData.forEach(unit => {
                const option = document.createElement('option');
                option.value = unit.id;
                option.textContent = unit.name;
                unitSelect.appendChild(option);
            });

            goodTypesData.forEach(type => {
                const option = document.createElement('option');
                option.value = type.id;
                option.textContent = type.name;
                goodTypeSelect.appendChild(option);
            });
        }

        function clearErrors() {
            document.querySelectorAll('[id$="Error"]').forEach(el => {
                el.classList.add('hidden');
                el.textContent = '';
            });
        }

        function showError(fieldId, message) {
            const errorElement = document.getElementById(fieldId + 'Error');
            if (errorElement) {
                errorElement.textContent = message;
                errorElement.classList.remove('hidden');
            }
        }

        function validateForm() {
            clearErrors();
            let isValid = true;
            const fields = {
                senderCityId: document.getElementById('senderCityId').value,
                recipientCityId: document.getElementById('recipientCityId').value,
                unitId: document.getElementById('unitId').value,
                goodTypeId: document.getElementById('goodTypeId').value,
                quantity: parseFloat(document.getElementById('quantity').value),
                weight: parseFloat(document.getElementById('weight').value)
            };

            if (!fields.senderCityId) {
                showError('senderCityId', '{{ __("validation.required", ["attribute" => "sender city"]) }}');
                isValid = false;
            }
            if (!fields.recipientCityId) {
                showError('recipientCityId', '{{ __("validation.required", ["attribute" => "recipient city"]) }}');
                isValid = false;
            }
            if (!fields.unitId) {
                showError('unitId', '{{ __("validation.required", ["attribute" => "unit"]) }}');
                isValid = false;
            }
            if (!fields.goodTypeId) {
                showError('goodTypeId', '{{ __("validation.required", ["attribute" => "good type"]) }}');
                isValid = false;
            }
            if (!fields.quantity || fields.quantity < 0.1) {
                showError('quantity', '{{ __("validation.numeric", ["attribute" => "quantity"]) }}');
                isValid = false;
            }
            if (isNaN(fields.weight) || fields.weight < 0) {
                showError('weight', '{{ __("validation.numeric", ["attribute" => "weight"]) }}');
                isValid = false;
            }

            return isValid;
        }

        document.getElementById('quickTripForm').addEventListener('submit', function(e) {
            e.preventDefault();

            if (isSubmitting || !validateForm()) {
                return;
            }

            isSubmitting = true;
            const submitBtn = this.querySelector('[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = '{{ __("common.loading") }}...';

            const vehicleId = document.getElementById('vehicleId').value;
            const formData = new FormData(this);

            fetch(`{{ url('/vehicles') }}/${vehicleId}/quick-trip`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            })
                .then(response => {
                    if (response.ok) {
                        closeQuickTripModal();
                        showSuccessMessage('{{ __("messages.trip_created_successfully") }}');
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else if (response.status === 422) {
                        return response.json().then(data => {
                            Object.keys(data.errors || {}).forEach(field => {
                                const fieldId = field.replace(/_/g, '');
                                showError(fieldId, (data.errors[field] || [])[0]);
                            });
                            throw new Error('Validation failed');
                        });
                    } else {
                        throw new Error('{{ __("messages.error_occurred") }}');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert(error.message || '{{ __("messages.error_occurred") }}');
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                    isSubmitting = false;
                });
        });

        document.getElementById('quickTripModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeQuickTripModal();
            }
        });
    </script>
@endsection
