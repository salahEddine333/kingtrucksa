@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-yellow-500 via-yellow-600 to-orange-500 px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">{{ __('admin.edit_driver') }}</h1>
                        <p class="text-yellow-100">{{ __('admin.update_driver_information') }}</p>
                    </div>
                    <a href="{{ route('drivers.show', $driver) }}"
                       class="inline-flex items-center px-6 py-3 bg-white text-yellow-600 font-semibold rounded-xl hover:bg-yellow-50 transition-all duration-200 shadow-lg mt-4 sm:mt-0">
                        <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        {{ __('admin.back_to_drivers') }}
                    </a>
                </div>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('drivers.update', $driver) }}" class="p-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Basic Information -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                                </svg>
                                {{ __('admin.personal_information') }}
                            </h3>

                            <div class="space-y-4">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ __('profile.full_name') }} <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="name" name="name" value="{{ old('name', $driver->name) }}" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 @error('name') border-red-500 @enderror">
                                    @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="id_number" class="block text-sm font-medium text-gray-700 mb-2">{{ __('profile.identity_num') }}</label>
                                    <input type="text" id="id_number" name="id_number" value="{{ old('id_number', $driver->id_number) }}" maxlength="12"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 @error('id_number') border-red-500 @enderror">
                                    @error('id_number')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="version_number" class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ __('admin.version_number') }} <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" id="version_number" name="version_number" value="{{ old('version_number', $driver->version_number) }}" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 @error('version_number') border-red-500 @enderror">
                                    @error('version_number')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact & Additional Information -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                {{ __('admin.contact') }}
                            </h3>

                            <div class="space-y-4">
                                <div>
                                    <label for="driver_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ __('profile.phone_number') }} <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="driver_phone" name="driver_phone" value="{{ old('driver_phone', $driver->driver_phone) }}" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 @error('driver_phone') border-red-500 @enderror">
                                    @error('driver_phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div class="mt-8">
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <label for="driver_note" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.notes') }}</label>
                        <textarea id="driver_note" name="driver_note" rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 @error('driver_note') border-red-500 @enderror"
                                  placeholder="{{ __('transport.additional_notes') }}">{{ old('driver_note', $driver->driver_note) }}</textarea>
                        @error('driver_note')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="mt-8 flex flex-col sm:flex-row sm:justify-end space-y-3 sm:space-y-0 sm:space-x-4 rtl:space-x-reverse">
                    <a href="{{ route('drivers.show', $driver) }}"
                       class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition-all duration-200 font-medium text-center">
                        {{ __('common.cancel') }}
                    </a>
                    <button type="submit"
                            class="px-6 py-3 bg-yellow-600 text-white rounded-xl hover:bg-yellow-700 hover:scale-105 transition-all duration-200 font-semibold shadow-lg flex items-center justify-center">
                        <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ __('common.update') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
