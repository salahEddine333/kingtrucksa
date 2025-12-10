@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">{{ __('good_types.edit_good_type') }}</h1>
            <p class="mt-2 text-sm text-gray-600">{{ __('good_types.update_good_type_info') }}</p>
        </div>

        <div class="max-w-2xl mx-auto mt-4">
            <div class="bg-white rounded-lg shadow">
                <form action="{{ route('admin.good-types.update', $goodType) }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="parent_id" class="block text-sm font-medium text-gray-700 mb-1">{{ __('good_types.parent_type_optional') }}</label>
                        <select name="parent_id" id="parent_id" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">{{ __('good_types.no_parent_root_type') }}</option>
                            @foreach($parentTypes as $parent)
                                <option value="{{ $parent->id }}" {{ old('parent_id', $goodType->parent_id) == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->{'name_'.app()->getLocale()} ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                        @error('parent_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="bayan_id" class="block text-sm font-medium text-gray-700 mb-1">{{ __('good_types.bayan_id') }}</label>
                        <input type="number" name="bayan_id" id="bayan_id" value="{{ old('bayan_id', $goodType->bayan_id) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @error('bayan_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="name_en" class="block text-sm font-medium text-gray-700 mb-1">{{ __('good_types.english_name') }}</label>
                        <input type="text" name="name_en" id="name_en" value="{{ old('name_en', $goodType->name_en ?? $goodType->name_english) }}" class="w-full px-3 py-2 border @error('name_en') border-red-500 @else border-gray-300 @enderror rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @error('name_en')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="name_ar" class="block text-sm font-medium text-gray-700 mb-1">{{ __('good_types.arabic_name') }}</label>
                        <input type="text" name="name_ar" id="name_ar" value="{{ old('name_ar', $goodType->name_ar ?? $goodType->name_arabic) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @error('name_ar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="name_hi" class="block text-sm font-medium text-gray-700 mb-1">{{ __('good_types.hindi_name') }}</label>
                        <input type="text" name="name_hi" id="name_hi" value="{{ old('name_hi', $goodType->name_hi) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @error('name_hi')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="name_fa" class="block text-sm font-medium text-gray-700 mb-1">{{ __('good_types.farsi_name') }}</label>
                        <input type="text" name="name_fa" id="name_fa" value="{{ old('name_fa', $goodType->name_fa) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @error('name_fa')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="name_ur" class="block text-sm font-medium text-gray-700 mb-1">{{ __('good_types.urdu_name') }}</label>
                        <input type="text" name="name_ur" id="name_ur" value="{{ old('name_ur', $goodType->name_ur) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @error('name_ur')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                            {{ __('good_types.update_good_type_button') }}
                        </button>
                        <a href="{{ route('admin.good-types.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-sm font-medium hover:bg-gray-300">
                            {{ __('good_types.cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
