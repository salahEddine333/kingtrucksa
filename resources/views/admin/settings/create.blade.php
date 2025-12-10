@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 px-8 py-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">Create New Setting</h1>
                    <p class="text-indigo-100">Add a new configuration setting</p>
                </div>
                <a href="{{ route('admin.settings.index') }}"
                   class="inline-flex items-center px-6 py-3 bg-white text-indigo-600 font-semibold rounded-xl hover:bg-indigo-50 transition-all duration-200 shadow-lg mt-4 sm:mt-0">
                    <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Settings
                </a>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.settings.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
            @csrf

            <!-- Basic Information -->
            <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
                <h3 class="text-lg font-semibold text-blue-900 mb-6">Basic Information</h3>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <label for="key" class="block text-sm font-medium text-gray-700 mb-2">
                            Setting Key <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="key" id="key" value="{{ old('key') }}" required
                               placeholder="e.g., contact_email"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('key') border-red-500 @enderror">
                        @error('key')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                            Setting Type <span class="text-red-500">*</span>
                        </label>
                        <select name="type" id="type" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <option value="">Select Type</option>
                            @foreach($types as $type)
                                <option value="{{ $type }}" {{ old('type') === $type ? 'selected' : '' }}>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="group" class="block text-sm font-medium text-gray-700 mb-2">
                            Group <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="group" id="group" value="{{ old('group') }}" required
                               placeholder="e.g., contact, hero, features"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                        @error('group')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
                        <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>
                </div>
            </div>

            <!-- Translations -->
            <div class="bg-green-50 rounded-xl p-6 border border-green-200">
                <h3 class="text-lg font-semibold text-green-900 mb-6">Translations</h3>

                <div class="space-y-6">
                    <!-- English Translation -->
                    <div class="bg-white rounded-lg p-4 border border-gray-200">
                        <h4 class="font-medium text-gray-900 mb-4">English</h4>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Label</label>
                                <input type="text" name="translations[0][label]" value="{{ old('translations.0.label') }}" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                <input type="hidden" name="translations[0][locale]" value="en">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                <input type="text" name="translations[0][description]" value="{{ old('translations.0.description') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Value</label>
                            <textarea name="translations[0][value]" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">{{ old('translations.0.value') }}</textarea>
                        </div>
                    </div>

                    <!-- Arabic Translation -->
                    <div class="bg-white rounded-lg p-4 border border-gray-200">
                        <h4 class="font-medium text-gray-900 mb-4">العربية</h4>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">التسمية</label>
                                <input type="text" name="translations[1][label]" value="{{ old('translations.1.label') }}" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                <input type="hidden" name="translations[1][locale]" value="ar">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">الوصف</label>
                                <input type="text" name="translations[1][description]" value="{{ old('translations.1.description') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">القيمة</label>
                            <textarea name="translations[1][value]" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">{{ old('translations.1.value') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Options -->
            <div class="bg-orange-50 rounded-xl p-6 border border-orange-200">
                <h3 class="text-lg font-semibold text-orange-900 mb-6">Additional Options</h3>

                <div class="space-y-4">
                    <div id="file-upload" class="hidden">
                        <label for="file" class="block text-sm font-medium text-gray-700 mb-2">Upload File</label>
                        <input type="file" name="file" id="file"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500">
                    </div>

                    <div id="select-options" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Options (JSON format)</label>
                        <textarea name="options" rows="4" placeholder='{"option1": "Label 1", "option2": "Label 2"}'
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500">{{ old('options') }}</textarea>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-orange-600 focus:ring-orange-500 ltr:mr-3 rtl:ml-3">
                        <label for="is_active" class="text-sm font-medium text-gray-700">Active</label>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex flex-col sm:flex-row sm:justify-end space-y-3 sm:space-y-0 sm:space-x-4 rtl:space-x-reverse pt-6 border-t border-gray-200">
                <a href="{{ route('admin.settings.index') }}"
                   class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition-all duration-200 font-medium text-center">
                    Cancel
                </a>
                <button type="submit"
                        class="px-6 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:scale-105 transition-all duration-200 font-semibold shadow-lg">
                    Create Setting
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('type').addEventListener('change', function() {
    const fileUpload = document.getElementById('file-upload');
    const selectOptions = document.getElementById('select-options');

    // Hide all conditional fields
    fileUpload.classList.add('hidden');
    selectOptions.classList.add('hidden');

    // Show relevant fields based on type
    if (this.value === 'file') {
        fileUpload.classList.remove('hidden');
    } else if (this.value === 'select') {
        selectOptions.classList.remove('hidden');
    }
});
</script>
@endsection
