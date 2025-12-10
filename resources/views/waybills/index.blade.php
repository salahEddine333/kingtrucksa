@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 via-purple-700 to-indigo-700 px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">{{ __('waybills.waybills_management') }}</h1>
                        <p class="text-purple-100">{{ __('waybills.create_new_waybill') }}</p>
                    </div>
                    <div class="mt-4 sm:mt-0">
                        <a href="{{ route('waybills.create') }}"
                           class="inline-flex items-center px-6 py-3 bg-white text-purple-600 font-semibold rounded-xl hover:bg-purple-50 hover:scale-105 transition-all duration-200 shadow-lg">
                            <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            {{ __('waybills.create_waybill') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="bg-gray-50 px-8 py-6 border-b border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                                <p class="text-sm font-medium text-gray-600">{{ __('waybills.total_waybills') }}</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $totalWaybills ?? 0 }}</p>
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
                                <p class="text-sm font-medium text-gray-600">{{ __('waybills.active_waybills') }}</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $activeWaybills ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                                <p class="text-sm font-medium text-gray-600">{{ __('waybills.in_progress') }}</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $inProgressWaybills ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                                <p class="text-sm font-medium text-gray-600">{{ __('waybills.completed_waybills') }}</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $completedWaybills ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-gray-50 px-8 py-6 border-b border-gray-200">
                <form method="GET" action="{{ route('waybills.index') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-2">{{ __('common.search') }}</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}"
                                   placeholder="{{ __('waybills.sender_name_search') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        </div>

                        <div>
                            <label for="bayan_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.waybill_number') }}</label>
                            <input type="text" name="bayan_id" id="bayan_id" value="{{ request('bayan_id') }}"
                                   placeholder="{{ __('waybills.search_by_trip_number') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.waybill_status') }}</label>
                            <select name="status" id="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="">{{ __('waybills.all_statuses') }}</option>
                                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('waybills.status_labels.active') }}</option>
                                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>{{ __('waybills.status_labels.completed') }}</option>
                                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>{{ __('waybills.status_labels.cancelled') }}</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>{{ __('waybills.status_labels.pending') }}</option>
                            </select>
                        </div>

                        <div>
                            <label for="trip_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('waybills.trip') }}</label>
                            <select name="trip_id" id="trip_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="">{{ __('waybills.all_trips') }}</option>
                                @foreach($trips ?? [] as $trip)
                                    <option value="{{ $trip->id }}" {{ request('trip_id') == $trip->id ? 'selected' : '' }}>
                                        {{ __('waybills.trip_number') }} #{{ $trip->id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-end space-x-2 rtl:space-x-reverse">
                            <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors font-medium">
                                {{ __('common.filter') }}
                            </button>
                            <a href="{{ route('waybills.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors font-medium">
                                {{ __('common.clear') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Waybills Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('waybills.waybill_id') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('waybills.trip_number') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('waybills.sender') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('waybills.recipient') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('waybills.shipping_cost') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('waybills.waybill_status_label') }}
                        </th>
                        <th scope="col" class="relative px-8 py-4">
                            <span class="sr-only">{{ __('admin.actions') }}</span>
                        </th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($waybills ?? [] as $waybill)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-8 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">#{{ $waybill->id }}</div>
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">#{{ $waybill->trip_id ?? __('common.not_specified') }}</div>
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $waybill->sender_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $waybill->sender_phone }}</div>
                                </div>
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $waybill->recipient_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $waybill->recipient_phone }}</div>
                                </div>
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-gray-900">{{ number_format($waybill->fare ?? 0, 2) }} {{ __('waybills.sar') }}</div>
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                    {{ $waybill->status === 'active' ? 'bg-green-100 text-green-800' :
                                       ($waybill->status === 'completed' ? 'bg-blue-100 text-blue-800' :
                                       ($waybill->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800')) }}">
                                    {{ __('waybills.status_labels.' . ($waybill->status ?? 'pending')) }}
                                </span>
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-sm font-medium">
                                <div class="flex items-center space-x-3 rtl:space-x-reverse">
                                    <a href="{{ route('waybills.show', $waybill) }}"
                                       class="text-blue-600 hover:text-blue-800 font-medium transition-colors duration-150">
                                        {{ __('common.view') }}
                                    </a>
                                    <a href="{{ route('waybills.edit', $waybill) }}"
                                       class="text-green-600 hover:text-green-800 font-medium transition-colors duration-150">
                                        {{ __('common.edit') }}
                                    </a>
                                    @if($waybill->status === 'active')
                                        <button onclick="showCloseModal({{ $waybill->id }})" class="text-purple-600 hover:text-purple-800 font-medium transition-colors duration-150">
                                            {{ __('waybills.close_waybill') }}
                                        </button>
                                        <button onclick="showCancelModal({{ $waybill->id }})" class="text-red-600 hover:text-red-800 font-medium transition-colors duration-150">
                                            {{ __('waybills.cancel_waybill') }}
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-8 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('waybills.no_waybills_found') }}</h3>
                                    <p class="text-gray-500 mb-4">{{ __('waybills.start_by_creating') }}</p>
                                    <a href="{{ route('waybills.create') }}"
                                       class="inline-flex items-center px-4 py-2 bg-purple-600 text-white font-medium rounded-lg hover:bg-purple-700 transition-colors">
                                        {{ __('waybills.create_new_waybill_btn') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if(isset($waybills) && $waybills->hasPages())
                <div class="bg-white px-8 py-6 border-t border-gray-200">
                    {{ $waybills->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Close Waybill Modal -->
    <div id="closeModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('waybills.close_waybill') }}</h3>
                    <button onclick="hideCloseModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="closeForm">
                    <div class="mb-4">
                        <label for="actual_delivery_date" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('waybills.actual_delivery_date') }}
                        </label>
                        <input type="date" id="actual_delivery_date" name="actual_delivery_date" required
                               value="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>
                    <div class="flex justify-end space-x-2 rtl:space-x-reverse">
                        <button type="button" onclick="hideCloseModal()"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">
                            {{ __('common.cancel') }}
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors">
                            {{ __('waybills.close_waybill') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Cancel Waybill Modal -->
    <div id="cancelModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('waybills.cancel_waybill') }}</h3>
                    <button onclick="hideCancelModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="cancelForm">
                    <div class="mb-4">
                        <label for="cancel_reason" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('waybills.cancel_reason') }}
                        </label>
                        <select id="cancel_reason" name="reason_id" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                            <option value="">{{ __('waybills.select_cancel_reason') }}</option>
                            @php
                                // You'll need to pass cancel reasons from the controller
                                // For now, I'll add some sample options
                                $cancelReasons = [
                                    ['id' => 1, 'name_ar' => 'طلب العميل', 'name_en' => 'Customer Request'],
                                    ['id' => 2, 'name_ar' => 'عدم توفر المركبة', 'name_en' => 'Vehicle Unavailable'],
                                    ['id' => 3, 'name_ar' => 'مشكلة في العنوان', 'name_en' => 'Address Issue'],
                                    ['id' => 4, 'name_ar' => 'أخرى', 'name_en' => 'Other'],
                                ];
                            @endphp
                            @foreach($cancelReasons as $reason)
                                @php
                                    $name = app()->getLocale() === 'ar' ? $reason['name_ar'] : $reason['name_en'];
                                @endphp
                                <option value="{{ $reason['id'] }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end space-x-2 rtl:space-x-reverse">
                        <button type="button" onclick="hideCancelModal()"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">
                            {{ __('common.cancel') }}
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors">
                            {{ __('waybills.cancel_waybill') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let currentWaybillId = null;

        function showCloseModal(waybillId) {
            currentWaybillId = waybillId;
            document.getElementById('closeModal').classList.remove('hidden');
        }

        function hideCloseModal() {
            document.getElementById('closeModal').classList.add('hidden');
            currentWaybillId = null;
        }

        function showCancelModal(waybillId) {
            currentWaybillId = waybillId;
            document.getElementById('cancelModal').classList.remove('hidden');
        }

        function hideCancelModal() {
            document.getElementById('cancelModal').classList.add('hidden');
            currentWaybillId = null;
        }

        document.getElementById('closeForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const actualDeliveryDate = document.getElementById('actual_delivery_date').value;

            if (!actualDeliveryDate) {
                alert('{{ __('waybills.please_enter_delivery_date') }}');
                return;
            }

            const route = `{{ route('waybills.close', ':id') }}`.replace(':id', currentWaybillId);

            fetch(route, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    actual_delivery_date: actualDeliveryDate
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        hideCloseModal();
                        location.reload();
                    } else {
                        alert('{{ __('waybills.error_closing_waybill') }}: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('{{ __('waybills.error_closing_waybill') }}');
                });
        });

        document.getElementById('cancelForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const reasonId = document.getElementById('cancel_reason').value;

            if (!reasonId) {
                alert('{{ __('waybills.please_select_cancel_reason') }}');
                return;
            }

            const route = `{{ route('waybills.cancel', ':id') }}`.replace(':id', currentWaybillId);

            fetch(route, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    reason_id: parseInt(reasonId)
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        hideCancelModal();
                        location.reload();
                    } else {
                        alert('{{ __('waybills.error_canceling_waybill') }}: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('{{ __('waybills.error_canceling_waybill') }}');
                });
        });

        // Close modals when clicking outside
        window.onclick = function(event) {
            const closeModal = document.getElementById('closeModal');
            const cancelModal = document.getElementById('cancelModal');

            if (event.target === closeModal) {
                hideCloseModal();
            }

            if (event.target === cancelModal) {
                hideCancelModal();
            }
        }
    </script>
@endsection
