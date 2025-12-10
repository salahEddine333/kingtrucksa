@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">{{ __('transport.transport_documents') }}</h1>
                        <p class="text-emerald-100">{{ __('transport.create_new_transport_document') }}</p>
                    </div>
                    <div class="mt-4 sm:mt-0">
                        <a href="{{ route('trips.create') }}"
                           class="inline-flex items-center px-6 py-3 bg-white text-emerald-600 font-semibold rounded-xl hover:bg-emerald-50 hover:scale-105 transition-all duration-200 shadow-lg">
                            <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            {{ __('transport.create_transport_document') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="bg-gray-50 px-8 py-6 border-b border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                                <p class="text-sm font-medium text-gray-600">{{ __('transport.total_documents') }}</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $trips->count() ?? 0 }}</p>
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
                                <p class="text-sm font-medium text-gray-600">{{ __('transport.completed') }}</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $trips->where('status', 'completed')->count() ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trips Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('transport.document_id') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('transport.received_date') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('transport.delivery_date') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('transport.main_driver') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('transport.vehicle') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('common.status') }}
                        </th>
                        <th scope="col" class="relative px-8 py-4">
                            <span class="sr-only">{{ __('transport.actions') }}</span>
                        </th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($trips ?? [] as $trip)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-8 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">#{{ $trip->id }}</div>
                                @if($trip->bayan_trip_id)
                                    <div class="text-xs text-green-600 font-medium">Bayan: {{ $trip->bayan_trip_id }}</div>
                                @endif
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $trip->received_date->format('M j, Y') }}
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $trip->expected_delivery_date->format('M j, Y') }}
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap">
                                @if($trip->driver)
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $trip->driver->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $trip->driver->driver_phone }}</div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-gray-500">{{ __('transport.no_driver') }}</span>
                                @endif
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap">
                                @if($trip->vehicle)
                                    <div class="text-sm font-medium text-gray-900">{{ $trip->vehicle->plate_number }}</div>
                                    <div class="text-xs text-gray-500">{{ $trip->vehicle->plate_right_letter }}{{ $trip->vehicle->plate_middle_letter }}{{ $trip->vehicle->plate_left_letter }}</div>
                                @else
                                    <span class="text-gray-500">{{ __('transport.no_vehicle') }}</span>
                                @endif
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                    {{ $trip->status === 'completed' ? 'bg-green-100 text-green-800' :
                                       ($trip->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                    {{ $trip->status === 'completed' ? __('transport.completed') :
                                       ($trip->status === 'pending' ? __('transport.pending') : __('common.active')) }}
                                </span>
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-sm font-medium">
                                <div class="flex items-center space-x-3 rtl:space-x-reverse">
                                    <a href="{{ route('trips.show', $trip) }}"
                                       class="text-blue-600 hover:text-blue-800 font-medium transition-colors duration-150">
                                        {{ __('transport.view') }}
                                    </a>
                                    <form action="{{ route('trips.destroy', $trip) }}" method="POST" class="inline my-0"
                                          onsubmit="return confirm('{{ __('transport.are_you_sure') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium transition-colors duration-150">
                                            {{ __('transport.delete') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-8 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('transport.no_transport_documents_found') }}</h3>
                                    <p class="text-gray-500 mb-4">{{ __('common.no_data_found') }}</p>
                                    <a href="{{ route('trips.create') }}"
                                       class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white font-medium rounded-lg hover:bg-emerald-700 transition-colors">
                                        {{ __('transport.create_transport_document') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if(isset($trips) && $trips->hasPages())
                <div class="bg-white px-8 py-6 border-t border-gray-200">
                    {{ $trips->links() }}
                </div>
            @endif
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden">
            @forelse($trips ?? [] as $trip)
                <div class="bg-white rounded-lg shadow-md p-4 mb-4 border border-gray-200">
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs font-medium text-gray-500">{{ __('transport.document_id') }}</p>
                            <p class="text-lg font-semibold text-gray-900">#{{ $trip->id }}</p>
                            @if($trip->bayan_trip_id)
                                <p class="text-xs text-green-600 font-medium">Bayan: {{ $trip->bayan_trip_id }}</p>
                            @endif
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500">{{ __('common.status') }}</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $trip->status === 'completed' ? 'bg-green-100 text-green-800' :
                                   ($trip->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                {{ $trip->status === 'completed' ? __('transport.completed') :
                                   ($trip->status === 'pending' ? __('transport.pending') : __('common.active')) }}
                            </span>
                        </div>

                        <div class="flex space-x-2 rtl:space-x-reverse pt-2 border-t border-gray-200 items-center">
                            <a href="{{ route('trips.show', $trip) }}"
                               class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-blue-100 text-blue-600 text-sm font-medium rounded-lg hover:bg-blue-200 transition-colors duration-150">
                                {{ __('transport.view') }}
                            </a>
                            <form action="{{ route('trips.destroy', $trip) }}" method="POST" class="inline flex-1 m-0"
                                  onsubmit="return confirm('{{ __('transport.are_you_sure') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-2 bg-red-100 text-red-600 text-sm font-medium rounded-lg hover:bg-red-200 transition-colors duration-150">
                                    {{ __('transport.delete') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg p-8 text-center border border-gray-200">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('transport.no_transport_documents_found') }}</h3>
                    <p class="text-gray-500 mb-4">{{ __('common.no_data_found') }}</p>
                    <a href="{{ route('trips.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white font-medium rounded-lg hover:bg-emerald-700 transition-colors">
                        {{ __('transport.create_transport_document') }}
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <div id="updateModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('transport.update_vehicle_driver') }}</h3>
                    <button onclick="hideUpdateModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div id="loadingIndicator" class="hidden text-center py-4">
                    <svg class="animate-spin h-5 w-5 text-emerald-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <p class="text-sm text-gray-600 mt-2">{{ __('common.loading') }}</p>
                </div>

                <form id="updateForm">
                    <div class="mb-4">
                        <label for="vehicle_id" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('transport.vehicle') }}
                        </label>
                        <select id="vehicle_id" name="vehicle_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="">{{ __('transport.select_vehicle') }}</option>
                            @foreach($vehicles ?? [] as $vehicle)
                                <option value="{{ $vehicle->id }}">
                                    {{ $vehicle->plate_number }} - {{ $vehicle->plate_right_letter }}{{ $vehicle->plate_middle_letter }}{{ $vehicle->plate_left_letter }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="driver_id" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('transport.main_driver') }}
                        </label>
                        <select id="driver_id" name="driver_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="">{{ __('transport.select_driver') }}</option>
                            @foreach($drivers ?? [] as $driver)
                                <option value="{{ $driver->id }}">{{ $driver->name }} - {{ $driver->driver_phone }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="extra_driver_id" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('transport.extra_driver') }}
                        </label>
                        <select id="extra_driver_id" name="extra_driver_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="">{{ __('transport.select_extra_driver') }}</option>
                            @foreach($drivers ?? [] as $driver)
                                <option value="{{ $driver->id }}">{{ $driver->name }} - {{ $driver->driver_phone }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end space-x-2 rtl:space-x-reverse">
                        <button type="button" onclick="hideUpdateModal()"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">
                            {{ __('common.cancel') }}
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 transition-colors">
                            {{ __('transport.update') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Update Vehicle/Driver Modal -->
    {{--    <div id="updateModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">--}}
    {{--        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">--}}
    {{--            <div class="mt-3">--}}
    {{--                <div class="flex items-center justify-between mb-4">--}}
    {{--                    <h3 class="text-lg font-medium text-gray-900">{{ __('transport.update_vehicle_driver') }}</h3>--}}
    {{--                    <button onclick="hideUpdateModal()" class="text-gray-400 hover:text-gray-600">--}}
    {{--                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
    {{--                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>--}}
    {{--                        </svg>--}}
    {{--                    </button>--}}
    {{--                </div>--}}
    {{--                <form id="updateForm">--}}
    {{--                    <div class="mb-4">--}}
    {{--                        <label for="vehicle_id" class="block text-sm font-medium text-gray-700 mb-2">--}}
    {{--                            {{ __('transport.vehicle') }}--}}
    {{--                        </label>--}}
    {{--                        <select id="vehicle_id" name="vehicle_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">--}}
    {{--                            <option value="">{{ __('transport.select_vehicle') }}</option>--}}
    {{--                            @foreach($vehicles ?? [] as $vehicle)--}}
    {{--                                <option value="{{ $vehicle->id }}">--}}
    {{--                                    {{ $vehicle->plate_number }} - {{ $vehicle->plate_right_letter }}{{ $vehicle->plate_middle_letter }}{{ $vehicle->plate_left_letter }}--}}
    {{--                                </option>--}}
    {{--                            @endforeach--}}
    {{--                        </select>--}}
    {{--                    </div>--}}
    {{--                    <div class="mb-4">--}}
    {{--                        <label for="driver_id" class="block text-sm font-medium text-gray-700 mb-2">--}}
    {{--                            {{ __('transport.main_driver') }}--}}
    {{--                        </label>--}}
    {{--                        <select id="driver_id" name="driver_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">--}}
    {{--                            <option value="">{{ __('transport.select_driver') }}</option>--}}
    {{--                            @foreach($drivers ?? [] as $driver)--}}
    {{--                                <option value="{{ $driver->id }}">{{ $driver->name }} - {{ $driver->driver_phone }}</option>--}}
    {{--                            @endforeach--}}
    {{--                        </select>--}}
    {{--                    </div>--}}
    {{--                    <div class="mb-4">--}}
    {{--                        <label for="extra_driver_id" class="block text-sm font-medium text-gray-700 mb-2">--}}
    {{--                            {{ __('transport.extra_driver') }}--}}
    {{--                        </label>--}}
    {{--                        <select id="extra_driver_id" name="extra_driver_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500">--}}
    {{--                            <option value="">{{ __('transport.select_extra_driver') }}</option>--}}
    {{--                            @foreach($drivers ?? [] as $driver)--}}
    {{--                                <option value="{{ $driver->id }}">{{ $driver->name }} - {{ $driver->driver_phone }}</option>--}}
    {{--                            @endforeach--}}
    {{--                        </select>--}}
    {{--                    </div>--}}
    {{--                    <div class="flex justify-end space-x-2 rtl:space-x-reverse">--}}
    {{--                        <button type="button" onclick="hideUpdateModal()"--}}
    {{--                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">--}}
    {{--                            {{ __('common.cancel') }}--}}
    {{--                        </button>--}}
    {{--                        <button type="submit"--}}
    {{--                                class="px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 transition-colors">--}}
    {{--                            {{ __('transport.update') }}--}}
    {{--                        </button>--}}
    {{--                    </div>--}}
    {{--                </form>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
<script>
    let currentTripId = null;

    async function showUpdateModal(tripId) {
        currentTripId = tripId;

        try {
            // Show modal and loading indicator
            document.getElementById('updateModal').classList.remove('hidden');
            document.getElementById('loadingIndicator').classList.remove('hidden');
            document.getElementById('updateForm').classList.add('hidden');

            // Fetch drivers and vehicles for this trip
            const response = await fetch(`/trips/${tripId}/get-vehicle-driver`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            });

            const data = await response.json();

            if (data.success) {
                // Populate vehicles dropdown
                const vehicleSelect = document.getElementById('vehicle_id');
                vehicleSelect.innerHTML = '<option value="">{{ __('transport.select_vehicle') }}</option>';

                data.vehicles.forEach(vehicle => {
                    const option = document.createElement('option');
                    option.value = vehicle.id;
                    option.textContent = `${vehicle.plate_number} - ${vehicle.plate_right_letter}${vehicle.plate_middle_letter}${vehicle.plate_left_letter}`;
                    if (vehicle.id == data.current_vehicle_id) {
                        option.selected = true;
                    }
                    vehicleSelect.appendChild(option);
                });

                // Populate drivers dropdowns
                const populateDriverDropdown = (selectId, currentDriverId) => {
                    const select = document.getElementById(selectId);
                    select.innerHTML = '<option value="">{{ __('transport.select_driver') }}</option>';

                    data.drivers.forEach(driver => {
                        const option = document.createElement('option');
                        option.value = driver.id;
                        option.textContent = `${driver.name} - ${driver.driver_phone}`;
                        if (driver.id == currentDriverId) {
                            option.selected = true;
                        }
                        select.appendChild(option);
                    });
                };

                populateDriverDropdown('driver_id', data.current_driver_id);
                populateDriverDropdown('extra_driver_id', data.current_extra_driver_id);

                // Hide loading, show form
                document.getElementById('loadingIndicator').classList.add('hidden');
                document.getElementById('updateForm').classList.remove('hidden');

                document.getElementById('updateForm').addEventListener('submit', function(e) {
                    e.preventDefault();

                    const vehicleId = document.getElementById('vehicle_id').value;
                    const driverId = document.getElementById('driver_id').value;
                    const extraDriverId = document.getElementById('extra_driver_id').value;

// Check if at least one field is selected
                    if (!vehicleId && !driverId && !extraDriverId) {
                        alert('{{ __('transport.please_select_at_least_one_field') }}');
                        return;
                    }

                    const route = `{{ route('trips.update-vehicle-driver', ':id') }}`.replace(':id', currentTripId);

                    fetch(route, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            vehicle_id: vehicleId || null,
                            driver_id: driverId || null,
                            extra_driver_id: extraDriverId || null
                        })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                hideUpdateModal();
                                location.reload();
                            } else {
                                alert('{{ __('transport.error_updating') }}: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('{{ __('transport.error_updating') }}');
                        });
                });

            } else {
                alert('Error loading data: ' + data.message);
                hideUpdateModal();
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error loading data');
            hideUpdateModal();
        }
    }

    function hideUpdateModal() {
        document.getElementById('updateModal').classList.add('hidden');
        currentTripId = null;
        document.getElementById('updateForm').reset();
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const updateModal = document.getElementById('updateModal');
        if (event.target === updateModal) {
            hideUpdateModal();
        }
    }

</script>
