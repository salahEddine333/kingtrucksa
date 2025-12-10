@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-2 max-w-4xl mx-auto mt-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">{{ __('admin.edit_driver') }}</h1>
            <p class="text-gray-600">{{ __('admin.update_driver_information') }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <form method="POST" action="{{ route('admin.drivers.update', $driver) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.associated_user_company') }}</label>
                    <select id="user_id" name="user_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('user_id') border-red-500 @enderror">
                        <option value="">{{ __('admin.select_user_company') }}</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id', $driver->user_id) == $user->id ? 'selected' : '' }}>
                                {{ $user->company_name }} ({{ ucfirst($user->user_type) }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('common.name') }}</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $driver->name) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                        @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="driver_type" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.driver_type') }}</label>
                        <input type="text" id="driver_type" name="driver_type" value="{{ old('driver_type', $driver->driver_type) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('driver_type') border-red-500 @enderror">
                        @error('driver_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="id_number" class="block text-sm font-medium text-gray-700 mb-2">{{ __('profile.identity_num') }}</label>
                        <input type="text" id="id_number" name="id_number" value="{{ old('id_number', $driver->id_number) }}" maxlength="12"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('id_number') border-red-500 @enderror">
                        @error('id_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="version_number" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.version_number') }}</label>
                        <input type="number" id="version_number" name="version_number" value="{{ old('version_number', $driver->version_number) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('version_number') border-red-500 @enderror">
                        @error('version_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="driver_phone" class="block text-sm font-medium text-gray-700 mb-2">{{ __('common.phone') }}</label>
                        <input type="text" id="driver_phone" name="driver_phone" value="{{ old('driver_phone', $driver->driver_phone) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('driver_phone') border-red-500 @enderror">
                        @error('driver_phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="driver_city" class="block text-sm font-medium text-gray-700 mb-2">{{ __('common.city') }}</label>
                        <input type="text" id="driver_city" name="driver_city" value="{{ old('driver_city', $driver->driver_city) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('driver_city') border-red-500 @enderror">
                        @error('driver_city')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <label for="driver_note" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.notes') }}</label>
                    <textarea id="driver_note" name="driver_note" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('driver_note') border-red-500 @enderror">{{ old('driver_note', $driver->driver_note) }}</textarea>
                    @error('driver_note')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-6 flex justify-end space-x-4 rtl:space-x-reverse">
                    <a href="{{ route('admin.drivers.show', $driver) }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        {{ __('common.cancel') }}
                    </a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        {{ __('common.update') }} {{ __('admin.driver') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
