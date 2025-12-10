@extends('layouts.app')
@section('content')
    <div class="max-w-4xl mx-auto mt-8">
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-4 bg-gradient-to-r from-primary to-blue-600">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-secondary">
                            {{ __('vehicle.show.title') }}
                        </h1>
                        <p class="text-gray-500 mt-1">{{ $vehicle->full_plate_number }}</p>
                    </div>
                    <div class="flex space-x-3 rtl:space-x-reverse">
                        <a href="{{ route('vehicles.edit', $vehicle) }}"
                           class="text-blue-600 px-4 py-2 rounded-lg bg-blue-50 hover:bg-blue-100 transition duration-200 font-medium flex items-center">
                            <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            {{ __('vehicle.show.edit_button') }}
                        </a>
                        <a href="{{ route('vehicles.index') }}"
                           class="text-green-600 px-4 py-2 rounded-lg bg-green-50 hover:bg-green-100 transition duration-200 font-medium flex items-center">
                            <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            {{ __('vehicle.show.back_to_list') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Vehicle Information -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 rtl:ml-2 ltr:mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                {{ __('vehicle.show.vehicle_info_title') }}
                            </h2>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                <span class="text-sm font-medium text-gray-500">
                                    {{ __('vehicle.show.full_plate_number') }}
                                </span>
                                    <span class="text-lg font-bold text-gray-900 bg-white px-4 py-2 rounded-lg border-2 border-primary">
                                    {{ $vehicle->full_plate_number }}
                                </span>
                                </div>
                                <div class="grid grid-cols-3 gap-4">
                                    <div class="text-center">
                                    <span class="text-xs text-gray-500 block">
                                        {{ __('vehicle.show.right_letter') }}
                                    </span>
                                        <span class="text-2xl font-bold text-primary bg-white px-3 py-2 rounded-lg border inline-block mt-1">
                                        {{ $vehicle->plate_right_letter }}
                                    </span>
                                    </div>
                                    <div class="text-center">
                                    <span class="text-xs text-gray-500 block">
                                        {{ __('vehicle.show.middle_letter') }}
                                    </span>
                                        <span class="text-2xl font-bold text-primary bg-white px-3 py-2 rounded-lg border inline-block mt-1">
                                        {{ $vehicle->plate_middle_letter }}
                                    </span>
                                    </div>
                                    <div class="text-center">
                                    <span class="text-xs text-gray-500 block">
                                        {{ __('vehicle.show.left_letter') }}
                                    </span>
                                        <span class="text-2xl font-bold text-primary bg-white px-3 py-2 rounded-lg border inline-block mt-1">
                                        {{ $vehicle->plate_left_letter }}
                                    </span>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                <span class="text-sm font-medium text-gray-500">
                                    {{ __('vehicle.show.plate_type') }}
                                </span>
                                    <span class="text-sm font-semibold text-gray-900 bg-secondary/10 text-secondary px-3 py-1 rounded-full">
                                    {{ $vehicle->plateType->{'name_' . app()->getLocale()} }}
                                </span>
                                </div>
                                <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                <span class="text-sm font-medium text-gray-500">
                                    {{ __('vehicle.show.vehicle_type') }}
                                </span>
                                    <span class="text-sm text-gray-900">
                                    {{ $vehicle->vehicle_type ?? __('vehicle.show.unset') }}
                                </span>
                                </div>
                                <div class="flex justify-between items-center py-3">
                                <span class="text-sm font-medium text-gray-500">
                                    {{ __('vehicle.show.vehicle_model') }}
                                </span>
                                    <span class="text-sm text-gray-900">
                                    {{ $vehicle->vehicle_model ?? __('vehicle.show.unset') }}
                                </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Driver Information -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 rtl:ml-2 ltr:mr-2 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                {{ __('vehicle.show.driver_info_title') }}
                            </h2>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                <span class="text-sm font-medium text-gray-500">
                                    {{ __('vehicle.show.driver_name') }}
                                </span>
                                    <span class="text-sm font-semibold text-gray-900">
                                    {{ $vehicle->driver->name }}
                                </span>
                                </div>
                                <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                <span class="text-sm font-medium text-gray-500">
                                    {{ __('vehicle.show.id_number') }}
                                </span>
                                    <span class="text-sm text-gray-900">
                                    {{ $vehicle->driver->id_number ?? __('vehicle.show.unset') }}
                                </span>
                                </div>
                                <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                <span class="text-sm font-medium text-gray-500">
                                    {{ __('vehicle.show.phone_number') }}
                                </span>
                                    <span class="text-sm text-gray-900 font-mono">
                                    {{ $vehicle->driver->driver_phone }}
                                </span>
                                </div>
                                <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                <span class="text-sm font-medium text-gray-500">
                                    {{ __('vehicle.show.city') }}
                                </span>
                                    <span class="text-sm text-gray-900">
                                    {{ $vehicle->driver->driver_city ?? __('vehicle.show.unset') }}
                                </span>
                                </div>
                                <div class="flex justify-between items-center py-3 border-b border-gray-200">
                                <span class="text-sm font-medium text-gray-500">
                                    {{ __('vehicle.show.document_number') }}
                                </span>
                                    <span class="text-sm text-gray-900">
                                    {{ $vehicle->driver->document_number }}
                                </span>
                                </div>
                                @if($vehicle->driver->driver_note)
                                    <div class="py-3">
                                    <span class="text-sm font-medium text-gray-500 block mb-2">
                                        {{ __('vehicle.show.notes') }}
                                    </span>
                                        <p class="text-sm text-gray-700 bg-white p-3 rounded-lg border">
                                            {{ $vehicle->driver->driver_note }}
                                        </p>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-6 pt-4 border-t border-gray-200">
                                <a href="{{ route('drivers.show', $vehicle->driver) }}"
                                   class="inline-flex items-center text-green-600 hover:text-green-700 font-medium">
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                    </svg>
                                    {{ __('vehicle.show.view_driver_details') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timestamps -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-500">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            {{ __('vehicle.show.created_at') }}: {{ $vehicle->created_at->format('Y-m-d H:i') }}
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            {{ __('vehicle.show.updated_at') }}: {{ $vehicle->updated_at->format('Y-m-d H:i') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
