@extends('layouts.admin')

@section('title', __('admin.drivers_management'))

@section('content')
    <div class="max-w-7xl mx-auto mt-8">
        <div class="space-y-6">
            <div class="flex justify-between items-center my-4">
                <h2 class="text-2xl font-bold text-gray-900">{{ __('admin.drivers_management') }}</h2>
                <a href="{{ route('admin.drivers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                    <i class="fas fa-plus ltr:mr-2 rtl:ml-2"></i>{{ __('common.add') }} {{ __('admin.driver') }}
                </a>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-blue-600 text-xl"></i>
                        </div>
                        <div class="ltr:ml-4 rtl:mr-4">
                            <p class="text-sm font-medium text-gray-600">{{ __('admin.total_drivers') }}</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $drivers->total() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-tie text-green-600 text-xl"></i>
                        </div>
                        <div class="ltr:ml-4 rtl:mr-4">
                            <p class="text-sm font-medium text-gray-600">{{ __('admin.main_drivers') }}</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $drivers->where('driver_type', 'main')->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-friends text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ltr:ml-4 rtl:mr-4">
                            <p class="text-sm font-medium text-gray-600">{{ __('admin.assistant_drivers') }}</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $drivers->where('driver_type', 'assistant')->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-building text-purple-600 text-xl"></i>
                        </div>
                        <div class="ltr:ml-4 rtl:mr-4">
                            <p class="text-sm font-medium text-gray-600">{{ __('admin.company_drivers') }}</p>
                            <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Driver::whereHas('user', function($q) { $q->where('user_type', 'company'); })->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Drivers Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.driver') }}</th>
                            <th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('auth.company') }}</th>
                            <th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('common.phone') }}</th>
                            <th class="px-6 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('common.actions') }}</th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($drivers as $driver)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-gray-500"></i>
                                        </div>
                                        <div class="ltr:ml-4 rtl:mr-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $driver->name }}</div>
                                            @if($driver->id_number)
                                                <div class="text-sm text-gray-500">{{ __('common.id') }}: {{ $driver->id_number }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $driver->user->company_name }}</div>
                                    <div class="text-sm text-gray-500">{{ ucfirst($driver->user->user_type) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $driver->driver_phone }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2 rtl:space-x-reverse">
                                    <a href="{{ route('admin.drivers.show', $driver) }}" class="text-blue-600 hover:text-blue-900">{{ __('common.view') }}</a>
                                    <a href="{{ route('admin.drivers.edit', $driver) }}" class="text-green-600 hover:text-green-900">{{ __('common.edit') }}</a>
                                    <form method="POST" action="{{ route('admin.drivers.destroy', $driver) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('{{ __('common.are_you_sure') }}')">{{ __('common.delete') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">{{ __('admin.no_drivers_found') }}</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if($drivers->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $drivers->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
