@extends('layouts.admin')

@section('content')
    <div class="max-w-7xl mx-auto mt-8">
        <div class="px-4 sm:px-6 lg:px-2">
            <div class="mb-8 flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ __('admin.vehicles_management') }}</h1>
                    <p class="text-gray-600">{{ __('admin.manage_all_vehicles') }}</p>
                </div>
                <a href="{{ route('admin.vehicles.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                    {{ __('admin.add_new_vehicle') }}
                </a>
            </div>

            <div class="mb-6 bg-white rounded-lg shadow-md p-6">
                <form method="GET" action="{{ route('admin.vehicles.index') }}" class="flex gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Search by Identity Number or Phone</label>
                        <input type="text" name="search" placeholder="Enter driver ID number or phone..." value="{{ request('search') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                            Search
                        </button>
                        @if(request('search'))
                            <a href="{{ route('admin.vehicles.index') }}" class="px-6 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 font-medium">
                                Clear
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('waybills.vehicle') }}</th>
                            <th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.plate_number') }}</th>
                            <th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('waybills.driver') }}</th>
                            <th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('auth.company') }}</th>
                            <th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.plate_type') }}</th>
                            <th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('common.actions') }}</th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($vehicles as $vehicle)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <div class="ltr:ml-4 rtl:mr-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $vehicle->vehicle_type ?: __('waybills.vehicle') }}</div>
                                            <div class="text-sm text-gray-500">{{ $vehicle->vehicle_model ?: __('waybills.not_specified') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $vehicle->full_plate_number }}</div>
                                    <div class="text-sm text-gray-500">{{ $vehicle->plateType->{'name_'. app()->getLocale()} ?? __('common.not_available') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $vehicle->driver->name }}</div>
                                    <div class="text-sm text-gray-500">{{ __('admin.driver_code') }}: {{ $vehicle->driver->id }}</div>
                                    <div class="text-sm text-gray-500">{{ $vehicle->driver->driver_phone }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($vehicle->driver->user)
                                        <div class="text-sm text-gray-900">{{ $vehicle->driver->user->company_name }}</div>
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    {{ $vehicle->driver->user->user_type === 'individual' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                    {{ ucfirst($vehicle->driver->user->user_type) }}
                                </span>
                                    @else
                                        <span class="text-gray-500">{{ __('admin.no_vehicle') }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                {{ $vehicle->plateType->{'name_'. app()->getLocale()} ?? __('common.not_available') }}
                            </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2 rtl:space-x-reverse">
                                    <a href="{{ route('admin.vehicles.show', $vehicle) }}" class="text-blue-600 hover:text-blue-900">{{ __('common.view') }}</a>
                                    <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('common.edit') }}</a>
                                    <form method="POST" action="{{ route('admin.vehicles.destroy', $vehicle) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900"
                                                onclick="return confirm('{{ __('common.are_you_sure') }}')">
                                            {{ __('common.delete') }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">{{ __('admin.no_vehicles_found') }}</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $vehicles->links() }}
            </div>
        </div>
    </div>
@endsection
