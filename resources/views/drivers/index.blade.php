@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">{{ __('admin.drivers_management') }}</h1>
                        <p class="text-blue-100">{{ __('admin.manage_all_users') }}</p>
                    </div>
                    <div class="mt-4 sm:mt-0">
                        <a href="{{ route('drivers.create') }}"
                           class="inline-flex items-center px-6 py-3 bg-white text-blue-600 font-semibold rounded-xl hover:bg-blue-50 hover:scale-105 transition-all duration-200 shadow-lg">
                            <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            {{ __('admin.create_new_driver') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="bg-gray-50 px-8 py-6 border-b border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                                <p class="text-sm font-medium text-gray-600">{{ __('admin.main_drivers') }}</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $mainDriversCount ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                                <p class="text-sm font-medium text-gray-600">{{ __('admin.assistant_drivers') }}</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $assistantDriversCount ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}">
                                <p class="text-sm font-medium text-gray-600">{{ __('admin.company_drivers') }}</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $companyDriversCount ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Drivers Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('admin.driver_code') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('common.name') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('admin.driver_type') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('common.phone') }}
                        </th>
                        <th scope="col" class="px-8 py-4 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('common.status') }}
                        </th>
                        <th scope="col" class="relative px-8 py-4">
                            <span class="sr-only">{{ __('admin.actions') }}</span>
                        </th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($drivers ?? [] as $driver)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-8 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $driver->driver_code ?? $driver->id }}</div>
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center {{ app()->getLocale() == 'ar' ? 'ml-4' : 'mr-4' }}">
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $driver->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $driver->id_number }} / {{ $driver->version_number }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                    {{ $driver->driver_type === 'main' ? 'bg-blue-100 text-blue-800' : ($driver->driver_type === 'assistant' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800') }}">
                                    {{ $driver->driver_type ?? __('common.not_specified') }}
                                </span>
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $driver->driver_phone }}
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $driver->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ __('common.'.$driver->status) }}
                                </span>
                            </td>
                            <td class="px-8 py-4 whitespace-nowrap text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-sm font-medium">
                                <div class="flex items-center space-x-3 rtl:space-x-reverse">
                                    <a href="{{ route('drivers.show', $driver) }}"
                                       class="text-blue-600 hover:text-blue-800 font-medium transition-colors duration-150">
                                        {{ __('common.view') }}
                                    </a>
                                    <a href="{{ route('drivers.edit', $driver) }}"
                                       class="text-green-600 hover:text-green-800 font-medium transition-colors duration-150">
                                        {{ __('common.edit') }}
                                    </a>
                                    <form action="{{ route('drivers.toggle-status', $driver) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="{{ $driver->status === 'active' ? 'text-yellow-600 hover:text-yellow-800' : 'text-green-600 hover:text-green-800' }} font-medium transition-colors duration-150">
                                            {{ $driver->status === 'active' ? __('common.disable') : __('common.enable') }}
                                        </button>
                                    </form>
                                    <form action="{{ route('drivers.destroy', $driver) }}" method="POST" class="inline"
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
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('admin.no_users_found') }}</h3>
                                    <p class="text-gray-500 mb-4">{{ __('common.no_data_found') }}</p>
                                    <a href="{{ route('drivers.create') }}"
                                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                        {{ __('admin.create_new_driver') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
