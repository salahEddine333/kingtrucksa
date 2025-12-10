@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8">
        <div class="sm:flex sm:items-center sm:justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ __('vehicle_locomotive_types.vehicle_locomotive_types') }}</h1>
                <p class="mt-2 text-sm text-gray-600">{{ __('vehicle_locomotive_types.manage_vehicle_locomotive_types') }}</p>
            </div>
            <div class="mt-3 sm:mt-0 flex gap-2">
                <a href="{{ route('admin.vehicle-locomotive-types.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                    {{ __('common.add') }} {{ __('vehicle_locomotive_types.add_locomotive_type') }}
                </a>
                <a href="{{ route('admin.vehicle-locomotive-types.import-view') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                    Import from Excel
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <p class="text-green-800">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('warning'))
            <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <p class="text-yellow-800">{{ session('warning') }}</p>
            </div>
        @endif

        @if($locomotiveTypes->count() > 0)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('vehicle_locomotive_types.id') }}</th>
                            <th class="px-3 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">EN Name</th>
                            <th class="px-3 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">EN Category</th>
                            <th class="px-3 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">AR Name</th>
                            <th class="px-3 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">AR Category</th>
                            <th class="px-3 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">HI Name</th>
                            <th class="px-3 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">HI Category</th>
                            <th class="px-3 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">FA Name</th>
                            <th class="px-3 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">FA Category</th>
                            <th class="px-3 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">UR Name</th>
                            <th class="px-3 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">UR Category</th>
                            <th class="px-3 py-3 ltr:text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('vehicle_locomotive_types.actions') }}</th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($locomotiveTypes as $type)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-4 whitespace-nowrap text-xs font-medium text-gray-900">#{{ $type->id }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs text-gray-600">{{ $type->name_en ?? 'N/A' }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs text-gray-600">{{ $type->category_en ?? 'N/A' }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs text-gray-600">{{ $type->name_ar ?? 'N/A' }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs text-gray-600">{{ $type->category_ar ?? 'N/A' }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs text-gray-600">{{ $type->name_hi ?? 'N/A' }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs text-gray-600">{{ $type->category_hi ?? 'N/A' }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs text-gray-600">{{ $type->name_fa ?? 'N/A' }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs text-gray-600">{{ $type->category_fa ?? 'N/A' }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs text-gray-600">{{ $type->name_ur ?? 'N/A' }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs text-gray-600">{{ $type->category_ur ?? 'N/A' }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs space-x-2 rtl:space-x-reverse">
                                    <a href="{{ route('admin.vehicle-locomotive-types.edit', $type) }}" class="text-blue-600 hover:text-blue-900">{{ __('vehicle_locomotive_types.edit') }}</a>
                                    <form method="POST" action="{{ route('admin.vehicle-locomotive-types.destroy', $type) }}" class="inline" onsubmit="return confirm('{{ __('vehicle_locomotive_types.delete_confirmation') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">{{ __('vehicle_locomotive_types.delete') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $locomotiveTypes->links() }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <p class="text-gray-600">{{ __('vehicle_locomotive_types.no_locomotive_types_found') }}</p>
            </div>
        @endif
    </div>
@endsection
