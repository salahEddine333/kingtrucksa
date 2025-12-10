@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">{{ __('vehicle_locomotive_types.edit_locomotive_type') }}</h1>
            <p class="mt-2 text-sm text-gray-600">{{ __('vehicle_locomotive_types.update_locomotive_type_info') }}</p>
        </div>

        <div class="max-w-2xl mx-auto mt-4">
            <div class="bg-white rounded-lg shadow">
                <form action="{{ route('admin.vehicle-locomotive-types.update', $vehicleLocomotiveType) }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid lg:grid-cols-5 sm:grid-cols-1 space-x-2 rtl:space-x-reverse">
                        <div>
                            <label for="name_en" class="block text-sm font-medium text-gray-700 mb-1">{{ __('vehicle_locomotive_types.english_name') }}</label>
                            <input type="text" name="name_en" id="name_en" value="{{ old('name_en', $vehicleLocomotiveType->name_en) }}" class="w-full px-3 py-2 border @error('name_en') border-red-500 @else border-gray-300 @enderror rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('name_en')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="name_ar" class="block text-sm font-medium text-gray-700 mb-1">{{ __('vehicle_locomotive_types.arabic_name') }}</label>
                            <input type="text" name="name_ar" id="name_ar" value="{{ old('name_ar', $vehicleLocomotiveType->name_ar) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('name_ar')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="name_hi" class="block text-sm font-medium text-gray-700 mb-1">{{ __('vehicle_locomotive_types.hindi_name') }}</label>
                            <input type="text" name="name_hi" id="name_hi" value="{{ old('name_hi', $vehicleLocomotiveType->name_hi) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('name_hi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="name_fa" class="block text-sm font-medium text-gray-700 mb-1">{{ __('vehicle_locomotive_types.farsi_name') }}</label>
                            <input type="text" name="name_fa" id="name_fa" value="{{ old('name_fa', $vehicleLocomotiveType->name_fa) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('name_fa')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="name_ur" class="block text-sm font-medium text-gray-700 mb-1">{{ __('vehicle_locomotive_types.urdu_name') }}</label>
                            <input type="text" name="name_ur" id="name_ur" value="{{ old('name_ur', $vehicleLocomotiveType->name_ur) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('name_ur')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Category --}}

                    <div class="grid lg:grid-cols-5 sm:grid-cols-1 space-x-2 rtl:space-x-reverse">
                        <div>
                            <label for="category_en" class="block text-sm font-medium text-gray-700 mb-1">{{ __('vehicle_locomotive_types.english_category') }}</label>
                            <input type="text" name="category_en" id="category_en" value="{{ old('category_en', $vehicleLocomotiveType->category_en) }}" class="w-full px-3 py-2 border @error('category_en') border-red-500 @else border-gray-300 @enderror rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('category_en')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="category_ar" class="block text-sm font-medium text-gray-700 mb-1">{{ __('vehicle_locomotive_types.arabic_category') }}</label>
                            <input type="text" name="category_ar" id="category_ar" value="{{ old('category_ar', $vehicleLocomotiveType->category_ar) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('category_ar')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="category_hi" class="block text-sm font-medium text-gray-700 mb-1">{{ __('vehicle_locomotive_types.hindi_category') }}</label>
                            <input type="text" name="category_hi" id="category_hi" value="{{ old('category_hi', $vehicleLocomotiveType->category_hi) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('category_hi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="category_fa" class="block text-sm font-medium text-gray-700 mb-1">{{ __('vehicle_locomotive_types.farsi_category') }}</label>
                            <input type="text" name="category_fa" id="category_fa" value="{{ old('category_fa', $vehicleLocomotiveType->category_fa) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('category_fa')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="category_ur" class="block text-sm font-medium text-gray-700 mb-1">{{ __('vehicle_locomotive_types.urdu_category') }}</label>
                            <input type="text" name="category_ur" id="category_ur" value="{{ old('category_ur', $vehicleLocomotiveType->category_ur) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('category_ur')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                            {{ __('vehicle_locomotive_types.update_locomotive_type_button') }}
                        </button>
                        <a href="{{ route('admin.vehicle-locomotive-types.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-sm font-medium hover:bg-gray-300">
                            {{ __('vehicle_locomotive_types.cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
