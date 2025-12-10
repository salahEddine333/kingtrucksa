@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-6 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">{{ __('admin.edit_version') }} {{ $termsPolicy->version }}</h1>
            <p class="text-gray-600 mt-2">{{ __('admin.edit_terms_version') }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-8">
            <form method="POST" action="{{ route('admin.terms-policies.update', $termsPolicy) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="content" class="block text-sm font-semibold text-gray-700 mb-2">
                        {{ __('admin.content') }} <span class="text-red-600">*</span>
                    </label>
                    <textarea id="content" name="content" rows="15" required
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 @error('content') border-red-500 ring-2 ring-red-200 @enderror"
                              placeholder="{{ __('admin.enter_terms_content') }}">{{ old('content', $termsPolicy->content) }}</textarea>
                    @error('content')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', $termsPolicy->is_active) ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                    <label for="is_active" class="ltr:ml-3 rtl:mr-3 block text-sm text-gray-700">
                        {{ __('admin.make_active') }}
                    </label>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors shadow-lg hover:shadow-xl transform hover:scale-105">
                        {{ __('admin.update_version') }}
                    </button>
                    <a href="{{ route('admin.terms-policies.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-3 rounded-lg font-semibold transition-colors">
                        {{ __('admin.cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
