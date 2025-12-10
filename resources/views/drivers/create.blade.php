@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto mt-8">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-white">{{ __('drivers.add_new_driver') }}</h1>
                        <p class="text-green-100 mt-1">{{ __('drivers.create_new_driver') }}</p>
                    </div>
                    <a href="{{ route('drivers.index') }}" class="bg-white text-green-600 px-4 py-2 rounded-lg hover:bg-green-50 transition duration-200">
                        <i class="fas fa-arrow-left ltr:mr-2 rtl:ml-2"></i>{{ __('drivers.back_to_drivers') }}
                    </a>
                </div>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('drivers.store') }}" class="p-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Basic Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">{{ __('drivers.basic_information') }}</h3>

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('drivers.full_name') }}</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent @error('name') border-red-500 @enderror">
                            @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="id_number" class="block text-sm font-medium text-gray-700 mb-2">{{ __('drivers.id_number') }}</label>
                            <input type="text" id="id_number" name="id_number" value="{{ old('id_number') }}" maxlength="12"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent @error('id_number') border-red-500 @enderror">
                            @error('id_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- Contact & Additional Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">{{ __('drivers.contact_additional_information') }}</h3>

                        <div>
                            <label for="driver_phone" class="block text-sm font-medium text-gray-700 mb-2">{{ __('drivers.phone_number') }}</label>
                            <input type="text" id="driver_phone" name="driver_phone" value="{{ old('driver_phone') }}" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent @error('driver_phone') border-red-500 @enderror">
                            @error('driver_phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="version_number" class="block text-sm font-medium text-gray-700 mb-2">{{ __('drivers.version_number') }}</label>
                            <input type="number" id="version_number" name="version_number" value="{{ old('version_number') }}" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent @error('version_number') border-red-500 @enderror">
                            @error('version_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div class="mt-6">
                    <label for="driver_note" class="block text-sm font-medium text-gray-700 mb-2">{{ __('drivers.notes') }}</label>
                    <textarea id="driver_note" name="driver_note" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent @error('driver_note') border-red-500 @enderror"
                              placeholder="{{ __('drivers.notes_placeholder') }}">{{ old('driver_note') }}</textarea>
                    @error('driver_note')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="mt-8 flex justify-end space-x-4 rtl:space-x-reverse">
                    <a href="{{ route('drivers.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-200">
                        {{ __('drivers.cancel') }}
                    </a>
                    <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition duration-200">
                        <i class="fas fa-save ltr:mr-2 rtl:ml-2"></i>{{ __('drivers.create_driver') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
