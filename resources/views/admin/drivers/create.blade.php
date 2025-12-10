@extends('layouts.admin')

@section('title', __('admin.create_new_driver'))

@section('content')
    <div class="max-w-4xl mx-auto mt-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900">{{ __('admin.create_new_driver') }}</h2>
                <a href="{{ route('admin.drivers.index') }}" class="text-gray-600 hover:text-gray-800">
                    <i class="fas fa-times text-xl"></i>
                </a>
            </div>

            <form method="POST" action="{{ route('admin.drivers.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Basic Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('common.basic_information') }}</h3>

                        <div>
                            <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.associated_user_company') }} *</label>
                            <select id="user_id" name="user_id" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('user_id') border-red-500 @enderror">
                                <option value="">{{ __('admin.select_user_company') }}</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->company_name }} ({{ ucfirst($user->user_type) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('common.name') }} *</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror">
                            @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="id_number" class="block text-sm font-medium text-gray-700 mb-2">{{ __('profile.identity_num') }}</label>
                            <input type="text" id="id_number" name="id_number" value="{{ old('id_number') }}" maxlength="12"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('id_number') border-red-500 @enderror">
                            @error('id_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="version_number" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.version_number') }} *</label>
                            <input type="number" id="version_number" name="version_number" value="{{ old('version_number') }}" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('version_number') border-red-500 @enderror">
                            @error('version_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Contact & Additional Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('admin.contact') }}</h3>

                        <div>
                            <label for="driver_phone" class="block text-sm font-medium text-gray-700 mb-2">{{ __('common.phone') }} *</label>
                            <input type="text" id="driver_phone" name="driver_phone" value="{{ old('driver_phone') }}" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('driver_phone') border-red-500 @enderror">
                            @error('driver_phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="driver_city" class="block text-sm font-medium text-gray-700 mb-2">{{ __('common.city') }}</label>
                            <input type="text" id="driver_city" name="driver_city" value="{{ old('driver_city') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('driver_city') border-red-500 @enderror">
                            @error('driver_city')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label for="driver_note" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.notes') }}</label>
                    <textarea id="driver_note" name="driver_note" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('driver_note') border-red-500 @enderror"
                              placeholder="{{ __('transport.additional_notes') }}">{{ old('driver_note') }}</textarea>
                    @error('driver_note')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('admin.drivers.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-200">
                        {{ __('common.cancel') }}
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                        {{ __('common.create') }} {{ __('admin.driver') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
