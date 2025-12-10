@extends('layouts.app')

@section('content')
    @php
        $pageMetadata = [
            'title' => __('seo.dashboard_title'),
            'description' => __('seo.dashboard_description'),
            'keywords' => __('seo.dashboard_description'),
            'image' => '/public/logo.png'
        ];
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <!-- Welcome Header -->
        <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 rounded-2xl shadow-xl p-8 mb-8 text-white">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">{{ __('seo.dashboard_h1') }}</h1>
                    <p class="text-blue-100 text-lg">{{ __('admin.dashboard') }} - {{ __('transport.transport_documents') }}</p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <div class="flex items-center space-x-4 rtl:space-x-reverse">
                        @if(auth()->user()->plan)
                            <div class="bg-white/20 backdrop-blur-sm rounded-xl px-4 py-2">
                                <div class="text-sm text-blue-100">{{ __('profile.current_plan') }}</div>
                                <div class="font-semibold">{{ auth()->user()->plan->name }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>


        <!-- Quick Actions - Repositioned to Top -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <a href="{{ route('trips.create') }}" class="group bg-gradient-to-br from-emerald-50 to-green-50 rounded-xl shadow-lg p-6 border border-emerald-200 hover:shadow-xl hover:scale-105 transition-all duration-200">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center group-hover:bg-emerald-200 transition-colors">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                        <h3 class="text-lg font-semibold text-gray-900 group-hover:text-emerald-600 transition-colors">{{ __('transport.create_transport_document') }}</h3>
                        <p class="text-sm text-gray-600">{{ __('transport.create_new_transport_document') }}</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('vehicles.index') }}" class="group bg-gradient-to-br from-blue-50 to-cyan-50 rounded-xl shadow-lg p-6 border border-blue-200 hover:shadow-xl hover:scale-105 transition-all duration-200">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2v0a2 2 0 01-2 2H8a2 2 0 01-2-2v0a2 2 0 01-2-2V9a2 2 0 012-2h2z"></path>
                        </svg>
                    </div>
                    <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                        <h3 class="text-lg font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">{{ __('admin.vehicles_quick_access') }}</h3>
                        <p class="text-sm text-gray-600">{{ __('admin.manage_vehicles') }}</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <!-- Total Trips -->
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-200">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                        <p class="text-sm font-medium text-gray-600">{{ __('transport.total_documents') }}</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalTrips ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Drivers -->
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-200">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                        <p class="text-sm font-medium text-gray-600">{{ __('admin.drivers_management') }}</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalDrivers ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Vehicles -->
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-200">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2v0a2 2 0 01-2 2H8a2 2 0 01-2-2v0a2 2 0 01-2-2V9a2 2 0 012-2h2z"></path>
                        </svg>
                    </div>
                    <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                        <p class="text-sm font-medium text-gray-600">{{ __('admin.vehicles_management') }}</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalVehicles ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 {{ auth()->user()->user_type === 'company' ? 'md:grid-cols-2' : '' }} gap-6 mb-8 hidden">
            <a href="{{ route('trips.create') }}" class="group bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl hover:scale-105 transition-all duration-200">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center group-hover:bg-emerald-200 transition-colors">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                        <h3 class="text-lg font-semibold text-gray-900 group-hover:text-emerald-600 transition-colors">{{ __('transport.create_transport_document') }}</h3>
                        <p class="text-sm text-gray-600">{{ __('transport.create_new_transport_document') }}</p>
                    </div>
                </div>
            </a>

            @if(auth()->user()->user_type === 'company')
                <a href="{{ route('drivers.create') }}" class="group bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl hover:scale-105 transition-all duration-200">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                            <h3 class="text-lg font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">{{ __('admin.create_new_driver') }}</h3>
                            <p class="text-sm text-gray-600">{{ __('admin.drivers_management') }}</p>
                        </div>
                    </div>
                </a>
            @endif
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="px-8 py-6 bg-gray-50 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">{{ __('trips.recent_trips') }}</h2>
            </div>
            <div class="p-8">
                @if(isset($recentTrips) && $recentTrips->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentTrips as $trip)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center {{ app()->getLocale() == 'ar' ? 'ml-4' : 'mr-4' }}">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900">{{ __('transport.document_id') }} #{{ $trip->id }}</div>
                                        <div class="text-sm text-gray-500">{{ $trip->received_date->format('M j, Y') }}</div>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3 rtl:space-x-reverse">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                    {{ $trip->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">

                                    {{ __('common.'.$trip->status) }}
                                </span>
                                    <a href="{{ route('trips.show', $trip) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                        {{ __('common.view') }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('transport.no_transport_documents_found') }}</h3>
                        <p class="text-gray-500">{{ __('transport.create_new_transport_document') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
