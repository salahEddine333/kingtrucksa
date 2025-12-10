@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Import Vehicle Locomotive Types</h1>
            <p class="text-gray-600 mt-2">Import vehicle types from Excel file</p>
        </div>

        <div class="grid grid-cols-3 gap-6">
            <div class="col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <form method="POST" action="{{ route('admin.vehicle-locomotive-types.import') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-6">
                            <label for="file" class="block text-sm font-medium text-gray-700 mb-2">
                                Excel File (XLSX, XLS, CSV)
                            </label>
                            <input type="file" id="file" name="file" accept=".xlsx,.xls,.csv" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('file') border-red-500 @enderror">
                            @error('file')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                Import
                            </button>
                            <a href="{{ route('admin.vehicle-locomotive-types.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-span-1">
                <div class="bg-blue-50 rounded-lg shadow-md p-6">
                    <h3 class="text-sm font-bold text-blue-900 mb-4">File Format</h3>
                    <p class="text-sm text-blue-800 mb-4">
                        Your Excel file should contain two columns:
                    </p>
                    <ul class="text-sm text-blue-800 space-y-2 mb-6">
                        <li class="flex items-center">
                            <span class="inline-flex items-center justify-center h-5 w-5 rounded-full bg-blue-200 text-xs font-semibold ltr:mr-2 rtl:ml-2">1</span>
                            <span><strong>Category</strong> (Arabic)</span>
                        </li>
                        <li class="flex items-center">
                            <span class="inline-flex items-center justify-center h-5 w-5 rounded-full bg-blue-200 text-xs font-semibold ltr:mr-2 rtl:ml-2">2</span>
                            <span><strong>Type</strong> (Arabic)</span>
                        </li>
                    </ul>
                    <div class="border-t border-blue-200 pt-4">
                        <p class="text-xs text-blue-700 mb-2"><strong>Example:</strong></p>
                        <div class="bg-white rounded p-2 text-xs font-mono text-gray-700">
                            <div>السيارات | الشاحنة</div>
                            <div>السيارات | الحافلة</div>
                            <div>الدراجات | دراجة نارية</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
