@extends('layouts.app')

@section('title', __('transport.transport_document_details'))

@section('content')
    <!-- Post-Creation Modal -->
    @if(session('success') && $trip->bayan_trip_id)
        <div id="postCreationModal" class="fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center">
            <div class="relative bg-white rounded-lg shadow-2xl max-w-md w-full mx-4">
                <div class="p-6">
                    <div class="flex items-center justify-center w-12 h-12 mx-auto bg-green-100 rounded-full mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h3 class="text-center text-lg font-medium text-gray-900 mb-2">{{ __('messages.trip_created_successfully') }}</h3>
                    <p class="text-center text-gray-600 text-sm mb-6">{{ __('messages.what_would_you_like_to_do') }}</p>

                    <div id="actionStatus" class="hidden mb-4"></div>

                    <div class="space-y-3">
                        <button data-action="print" onclick="handleAction('print')" class="w-full flex items-center justify-center px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            {{ __('messages.print_document') }}
                        </button>

{{--                        <button data-action="whatsapp" onclick="handleAction('whatsapp')" class="w-full flex items-center justify-center px-4 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed">--}}
{{--                            <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" fill="currentColor" viewBox="0 0 24 24">--}}
{{--                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.272-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-4.998 1.534c-1.56.914-2.848 2.199-3.761 3.726-1.871 3.244-1.304 7.394 1.428 10.46 1.559 1.827 3.76 2.953 6.052 3.091 2.293.138 4.571-.54 6.233-1.916 2.339-1.933 3.792-4.854 3.92-7.995.087-2.163-.413-4.32-1.45-6.173-1.043-1.853-2.516-3.404-4.275-4.459-1.758-.854-3.634-1.223-5.505-1.068zm.037 13.121h-.028a8.7 8.7 0 01-4.378-1.237c-.339-.197-.632-.437-.896-.717-.266-.28-.494-.605-.672-.965-1.006-1.987-.542-4.736 1.178-6.36.87-.82 2.042-1.365 3.255-1.556 1.213-.191 2.436-.086 3.6.314 1.165.4 2.219 1.075 3.035 1.986.816.91 1.385 1.979 1.676 3.123.292 1.143.295 2.328.01 3.471-.628 2.55-2.362 4.71-4.626 5.636-2.263.926-4.82.741-6.98-.52"/>--}}
{{--                            </svg>--}}
{{--                            {{ __('messages.send_via_whatsapp') }}--}}
{{--                        </button>--}}

{{--                        <button data-action="both" onclick="handleAction('both')" class="w-full flex items-center justify-center px-4 py-3 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-lg transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed">--}}
{{--                            <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
{{--                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>--}}
{{--                            </svg>--}}
{{--                            {{ __('messages.do_both') }}--}}
{{--                        </button>--}}

                        <button onclick="hidePostCreationModal()" class="w-full px-4 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-lg transition duration-200">
                            {{ __('common.cancel') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showPostCreationModal();
            });
        </script>
    @endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center my-4">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('transport.transport_document_details') }} #{{ $trip->bayan_trip_id ?? $trip->id }}
                </h2>
                <div class="flex space-x-2 rtl:space-x-reverse">
                    <a href="{{ route('trips.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                        <svg class="w-5 h-5 inline md:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <span class="hidden md:block">{{ __('common.back') }}</span>
                    </a>
                    @if($trip->bayan_trip_id)
                        <button onclick="showUpdateModal({{ $trip->id }}, '{{ route('trips.get-vehicle-driver', $trip) }}')"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                            <svg class="w-5 h-5 inline md:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            <span class="hidden md:block">{{ __('transport.update_vehicle_driver') }}</span>
                        </button>
                        <a href="{{ route('trips.print', $trip->id) }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                            <svg class="w-5 h-5 inline md:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            <span class="hidden md:block">{{ __('common.print') }}</span>
                        </a>
                    @endif
                    <a href="{{ route('trips.edit', $trip->id) }}"
                       class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                        <svg class="w-5 h-5 inline md:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span class="hidden md:block">{{ __('common.edit') }}</span>
                    </a>
                </div>
            </div>

            <!-- Trip Status Card -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden my-4">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">{{ __('common.status') }}</h3>
                            @php
                                $statusClasses = [
                                    'active' => 'bg-green-100 text-green-800',
                                    'completed' => 'bg-blue-100 text-blue-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                    'expired' => 'bg-red-100 text-red-800',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusClasses[$trip->status ?? 'active'] }}">
                                {{ __('waybills.status_labels.' . ($trip->status ?? 'active')) }}
                            </span>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500">{{ __('common.created_at') }}</p>
                            <p class="text-lg font-medium">{{ $trip->created_at->format('Y-m-d H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trip Information -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 my-4">
                <!-- Basic Info -->
                <div class="bg-white shadow-lg rounded-lg overflow-hidden my-4">
                    <div class="bg-indigo-50 px-6 py-4 border-b border-indigo-200">
                        <h3 class="text-lg font-medium text-indigo-900">{{ __('transport.document_information') }}</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500">{{ __('transport.trip_id') }}</p>
                                <p class="text-lg text-gray-900">{{ $trip->bayan_trip_id ?? __('common.not_available') }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">{{ __('common.id') }}</p>
                                <p class="text-lg text-gray-900">#{{ $trip->id }}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500">{{ __('transport.received_date') }}</p>
                                <p class="text-lg text-gray-900">{{ $trip->received_date ? \Carbon\Carbon::parse($trip->received_date)->format('Y-m-d') : __('waybills.not_specified') }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">{{ __('transport.expected_delivery_date') }}</p>
                                <p class="text-lg text-gray-900">{{ $trip->expected_delivery_date ? \Carbon\Carbon::parse($trip->expected_delivery_date)->format('Y-m-d') : __('waybills.not_specified') }}</p>
                            </div>
                        </div>
                        @if($trip->notes)
                            <div>
                                <p class="text-sm font-medium text-gray-500">{{ __('transport.notes') }}</p>
                                <p class="text-gray-900">{{ $trip->notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Driver & Vehicle Info -->
                <div class="bg-white shadow-lg rounded-lg overflow-hidden my-4">
                    <div class="bg-green-50 px-6 py-4 border-b border-green-200">
                        <h3 class="text-lg font-medium text-green-900">{{ __('transport.vehicle_driver_assignment') }}</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">{{ __('transport.main_driver') }}</p>
                            <p class="text-lg text-gray-900">{{ $trip->driver->name ?? __('waybills.not_specified') }}</p>
                            @if($trip->driver)
                                <p class="text-sm text-gray-600">{{ $trip->driver->id_number }} - {{ $trip->driver->driver_phone }}</p>
                            @endif
                        </div>

                        @if($trip->extraDriver)
                            <div>
                                <p class="text-sm font-medium text-gray-500">{{ __('transport.extra_driver') }}</p>
                                <p class="text-lg text-gray-900">{{ $trip->extraDriver->name }}</p>
                                <p class="text-sm text-gray-600">{{ $trip->extraDriver->id_number }} - {{ $trip->extraDriver->driver_phone }}</p>
                            </div>
                        @endif

                        <div>
                            <p class="text-sm font-medium text-gray-500">{{ __('transport.vehicle') }}</p>
                            @if($trip->vehicle)
                                <p class="text-lg text-gray-900">{{ $trip->vehicle->plate_number }}</p>
                                <p class="text-sm text-gray-600">
                                    {{ $trip->vehicle->plate_right_letter }}{{ $trip->vehicle->plate_middle_letter }}{{ $trip->vehicle->plate_left_letter }}
                                    - {{ $trip->vehicle->plateType->name_ar ?? __('waybills.not_specified') }}
                                </p>
                            @else
                                <p class="text-lg text-gray-900">{{ __('waybills.not_specified') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Waybills -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden my-4">
                <div class="bg-purple-50 px-6 py-4 border-b border-purple-200">
                    <div class="flex justify-between items-center my-4">
                        <h3 class="text-lg font-medium text-purple-900">{{ __('transport.waybills_transport_documents_2') }} <span class="hidden md:block">({{ $trip->waybills->count() }})</span></h3>
{{--                        @if($trip->bayan_trip_id)--}}
{{--                            <a href="{{ route('waybills.create', ['trip_id' => $trip->id]) }}"--}}
{{--                               class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">--}}
{{--                                <svg class="w-5 h-5 inline md:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
{{--                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>--}}
{{--                                </svg>--}}
{{--                                <span class="hidden md:block">{{ __('waybills.add_waybill') }}</span>--}}
{{--                            </a>--}}
{{--                        @endif--}}
                    </div>
                </div>
                <div class="overflow-x-auto">
                    @if($trip->waybills->count() > 0)
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('waybills.waybill_number') }}</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('waybills.sender') }}</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('waybills.recipient') }}</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('waybills.shipping_cost') }}</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('common.status') }}</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('common.actions') }}</th>
                            </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($trip->waybills as $waybill)
                                <tr class="hover:bg-gray-50 transition duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        #{{ $waybill->bayan_waybill_id ?? $waybill->id }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <div>
{{--                                            <p class="font-medium">{{ $waybill->sender_name }}</p>--}}
                                            <p class="text-gray-500">{{ $waybill->sender_phone }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <div>
{{--                                            <p class="font-medium">{{ $waybill->recipient_name }}</p>--}}
                                            <p class="text-gray-500">{{ $waybill->recipient_phone }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format($waybill->fare, 2) }} {{ __('waybills.sar') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $waybillStatusClasses = [
                                                'active' => 'bg-green-100 text-green-800',
                                                'completed' => 'bg-blue-100 text-blue-800',
                                                'cancelled' => 'bg-red-100 text-red-800',
                                            ];
                                        @endphp
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $waybillStatusClasses[$waybill->status ?? 'active'] }}">
                                                {{ __('waybills.status_labels.' . ($waybill->status ?? 'active')) }}
                                            </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2 rtl:space-x-reverse">
                                            <a href="{{ route('waybills.show', $waybill->id) }}"
                                               class="text-indigo-600 hover:text-indigo-900 transition duration-200">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </a>
                                            @if($waybill->status === 'active')
                                                <a href="{{ route('waybills.edit', $waybill->id) }}"
                                                   class="text-yellow-600 hover:text-yellow-900 transition duration-200">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                </a>
                                                {{--                                                <button onclick="showCloseModal({{ $waybill->id }})"--}}
                                                {{--                                                        class="text-green-600 hover:text-green-900 transition duration-200">--}}
                                                {{--                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
                                                {{--                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>--}}
                                                {{--                                                    </svg>--}}
                                                {{--                                                </button>--}}
                                                <button onclick="showCancelModal({{ $waybill->id }})"
                                                        class="text-red-600 hover:text-red-900 transition duration-200">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('transport.no_waybills_for_document') }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ __('transport.add_first_waybill') }}</p>
                            @if($trip->bayan_trip_id)
                                <div class="mt-6">
                                    <a href="{{ route('waybills.create', ['trip_id' => $trip->id]) }}"
                                       class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700">
                                        <svg class="ml-2 -mr-1 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        {{ __('waybills.add_waybill') }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Update Vehicle/Driver Modal -->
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
                <form id="updateForm">
                    <div class="mb-4">
                        <label for="vehicle_id" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('transport.vehicle') }}
                        </label>
                        <select id="vehicle_id" name="vehicle_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">{{ __('transport.keep_current_vehicle') }}</option>
                            @php
                                $user = Auth::user();
                                $drivers = \App\Models\Driver::where('user_id', $user->id)->get();
                                $vehicles = \App\Models\Vehicle::whereIn('driver_id', $drivers->pluck('id'))->get();
                            @endphp
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" {{ $trip->vehicle_id == $vehicle->id ? 'selected' : '' }}>
                                    {{ $vehicle->plate_number }} - {{ $vehicle->plate_right_letter }}{{ $vehicle->plate_middle_letter }}{{ $vehicle->plate_left_letter }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="driver_id" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('transport.main_driver') }}
                        </label>
                        <select id="driver_id" name="driver_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">{{ __('transport.keep_current_driver') }}</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}" {{ $trip->driver_id == $driver->id ? 'selected' : '' }}>
                                    {{ $driver->name }} - {{ $driver->driver_phone }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="extra_driver_id" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('transport.extra_driver') }}
                        </label>
                        <select id="extra_driver_id" name="extra_driver_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">{{ __('transport.no_extra_driver') }}</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}" {{ $trip->extra_driver_id == $driver->id ? 'selected' : '' }}>
                                    {{ $driver->name }} - {{ $driver->driver_phone }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-yellow-600 mt-0.5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <p class="text-sm text-yellow-800">
                                {{ __('transport.update_warning') }}
                            </p>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-2 rtl:space-x-reverse">
                        <button type="button" onclick="hideUpdateModal()"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">
                            {{ __('common.cancel') }}
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                            {{ __('transport.update') }}
                        </button>
                    </div>
                </form>
            </div>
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
@endsection
<script>
    let currentWaybillId = null;

    function showCloseModal(waybillId) {
        currentWaybillId = waybillId;
        document.getElementById('closeModal').classList.remove('hidden');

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
    }

    function hideCloseModal() {
        document.getElementById('closeModal').classList.add('hidden');
        currentWaybillId = null;
    }

    function showCancelModal(waybillId) {
        currentWaybillId = waybillId;

        document.getElementById('cancelModal').classList.remove('hidden');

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
    }

    function hideCancelModal() {
        document.getElementById('cancelModal').classList.add('hidden');
        currentWaybillId = null;
    }

    // Close modals when clicking outside
    window.onclick = function(event) {
        const closeModal = document.getElementById('closeModal');
        const cancelModal = document.getElementById('cancelModal');
        const postCreationModal = document.getElementById('postCreationModal');
        const updateModal = document.getElementById('updateModal');

        if (event.target === closeModal) {
            hideCloseModal();
        }

        if (event.target === cancelModal) {
            hideCancelModal();
        }

        if (event.target === postCreationModal) {
            hidePostCreationModal();
        }

        if (event.target === updateModal) {
            hideUpdateModal();
        }
    }

    // Post-creation modal functionality
    function showPostCreationModal() {
        document.getElementById('postCreationModal').classList.remove('hidden');
    }

    function hidePostCreationModal() {
        document.getElementById('postCreationModal').classList.add('hidden');
    }

    function showUpdateModal(tripId, dataUrl) {
        document.getElementById('updateModal').classList.remove('hidden');

        fetch(dataUrl)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Fetched vehicle and driver data:', data);
                }
            })
            .catch(error => {
                console.error('Error fetching data:', error);
            });

        document.getElementById('updateForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const vehicleId = document.getElementById('vehicle_id').value;
            const driverId = document.getElementById('driver_id').value;
            const extraDriverId = document.getElementById('extra_driver_id').value;

            if (!vehicleId && !driverId && !extraDriverId) {
                alert('{{ __("messages.select_at_least_one_field") }}');
                return;
            }

            const requestData = {
                trip_id: tripId
            };

            if (vehicleId) {
                requestData.vehicle_id = vehicleId;
            }
            if (driverId) {
                requestData.driver_id = driverId;
            }
            if (extraDriverId) {
                requestData.extra_driver_id = extraDriverId;
            }

            const route = `{{ route('trips.update-vehicle-driver', ':id') }}`.replace(':id', tripId);

            fetch(route, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(requestData)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        hideUpdateModal();
                        alert('{{ __("messages.vehicle_driver_updated_successfully") }}');
                        location.reload();
                    } else {
                        alert('{{ __("messages.error_updating_vehicle_driver") }}: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('{{ __("messages.error_updating_vehicle_driver") }}');
                });
        });
    }

    function hideUpdateModal() {
        document.getElementById('updateModal').classList.add('hidden');
        document.getElementById('updateForm').reset();
    }

    async function handleAction(action) {
        const modal = document.getElementById('postCreationModal');
        const actionButtons = modal.querySelectorAll('button[data-action]');
        const statusDiv = document.getElementById('actionStatus');

        statusDiv.classList.add('hidden');
        statusDiv.textContent = '';

        actionButtons.forEach(btn => btn.disabled = true);

        try {
            if (action === 'print') {
                await handlePrintAction();
                showSuccessStatus(action, null);
            } else if (action === 'whatsapp') {
                await handleWhatsAppAction();
                showSuccessStatus(action, null);
            } else if (action === 'both') {
                await handlePrintAction();
                await handleWhatsAppAction();
                showSuccessStatus(action, null);
            }
        } catch (error) {
            showErrorStatus(error.message || 'Failed to process action');
        } finally {
            actionButtons.forEach(btn => btn.disabled = false);
        }
    }

    async function handlePrintAction() {
        try {
            const response = await fetch('{{ route("trips.print", $trip->id) }}');
            if (!response.ok) {
                throw new Error('Failed to retrieve document for printing');
            }
            const pdfBlob = await response.blob();
            const url = window.URL.createObjectURL(pdfBlob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'trip_{{ $trip->bayan_trip_id ?? $trip->id }}.pdf';
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            a.remove();
        } catch (error) {
            throw new Error('{{ __("messages.failed_to_print_document") }}: ' + error.message);
        }
    }

    async function handleWhatsAppAction() {
        try {
            const response = await fetch('{{ route("trips.post-creation-actions", $trip->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ action: 'whatsapp' })
            });

            const data = await response.json();

            if (!data.success) {
                throw new Error(data.message || 'Failed to send document via WhatsApp');
            }

            if (data.actions.whatsapp.status === 'failed') {
                throw new Error(data.actions.whatsapp.error || 'Failed to send document via WhatsApp');
            }
        } catch (error) {
            throw new Error('{{ __("messages.failed_to_send_whatsapp") }}: ' + error.message);
        }
    }

    function showSuccessStatus(action, data) {
        const statusDiv = document.getElementById('actionStatus');
        let message = '';

        if (action === 'print') {
            message = 'Document printed successfully!';
        } else if (action === 'whatsapp') {
            message = 'Document sent via WhatsApp successfully!';
        } else if (action === 'both') {
            message = 'Document printed and sent via WhatsApp successfully!';
        }

        statusDiv.innerHTML = `
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 flex items-start gap-3">
                <svg class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="font-medium text-green-800">${message}</p>
                </div>
            </div>
        `;
        statusDiv.classList.remove('hidden');

        setTimeout(() => {
            hidePostCreationModal();
        }, 2000);
    }

    function showErrorStatus(message) {
        const statusDiv = document.getElementById('actionStatus');
        statusDiv.innerHTML = `
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 flex items-start gap-3">
                <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="font-medium text-red-800">${message}</p>
                </div>
            </div>
        `;
        statusDiv.classList.remove('hidden');
    }
</script>
