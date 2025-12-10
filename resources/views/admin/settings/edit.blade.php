@extends('layouts.admin')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-cyan-600 px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">Edit Setting</h1>
                        <p class="text-blue-100">Update configuration setting</p>
                    </div>
                    <a href="{{ route('admin.settings.index') }}"
                       class="inline-flex items-center px-6 py-3 bg-white text-blue-600 font-semibold rounded-xl hover:bg-blue-50 transition-all duration-200 shadow-lg mt-4 sm:mt-0">
                        <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Settings
                    </a>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.settings.update', $setting) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
                @csrf
                @method('PUT')

                <!-- Basic Information -->
                <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
                    <h3 class="text-lg font-semibold text-blue-900 mb-6">Basic Information</h3>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <label for="key" class="block text-sm font-medium text-gray-700 mb-2">
                                Setting Key <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="key" id="key" value="{{ old('key', $setting->key) }}" required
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
                                    <option value="{{ $type }}" {{ old('type', $setting->type) === $type ? 'selected' : '' }}>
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
                            <input type="text" name="group" id="group" value="{{ old('group', $setting->group) }}" required
                                   placeholder="e.g., contact, hero, features"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            @error('group')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $setting->sort_order) }}" min="0"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                        </div>
                    </div>
                </div>

                <!-- Translations -->
                <div class="bg-green-50 rounded-xl p-6 border border-green-200">
                    <h3 class="text-lg font-semibold text-green-900 mb-6">Translations</h3>

                    <div class="space-y-6">
                        @foreach($setting->translations as $index => $translation)
                            <div class="bg-white rounded-lg p-4 border border-gray-200">
                                <h4 class="font-medium text-gray-900 mb-4">
                                    {{ $translation->locale === 'en' ? 'English' : 'العربية' }}
                                </h4>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            {{ $translation->locale === 'en' ? 'Label' : 'التسمية' }}
                                        </label>
                                        <input type="text" name="translations[{{ $index }}][label]" value="{{ old("translations.$index.label", $translation->label) }}" required
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                        <input type="hidden" name="translations[{{ $index }}][locale]" value="{{ $translation->locale }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            {{ $translation->locale === 'en' ? 'Description' : 'الوصف' }}
                                        </label>
                                        <input type="text" name="translations[{{ $index }}][description]" value="{{ old("translations.$index.description", $translation->description) }}"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ $translation->locale === 'en' ? 'Value' : 'القيمة' }}
                                    </label>
                                    <textarea name="translations[{{ $index }}][value]" rows="3"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">{{ old("translations.$index.value", is_array($translation->value) ? implode($translation->value) : $translation->value) }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Additional Options -->
                <div class="bg-orange-50 rounded-xl p-6 border border-orange-200">
                    <h3 class="text-lg font-semibold text-orange-900 mb-6">Additional Options</h3>

                    <div class="space-y-4">
                        <div id="file-upload" class="{{ $setting->type !== 'file' ? 'hidden' : '' }}">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Upload File</label>
                            @if($setting->type === 'file' && !empty($setting->value[0]))
                                <div class="mb-3 p-3 bg-white rounded-lg border border-gray-200">
                                    <p class="text-sm text-gray-600 mb-2">Current file:</p>
                                    <a href="{{ Storage::url($setting->value[0]) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                                        {{ basename($setting->value[0]) }}
                                    </a>
                                </div>
                            @endif
                            <input type="file" name="file" id="file"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500">
                            <p class="mt-1 text-sm text-gray-500">Leave empty to keep current file</p>
                        </div>

                        <div id="select-options" class="{{ $setting->type !== 'select' ? 'hidden' : '' }}">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Options (JSON format)</label>
                            <textarea name="options" rows="4" placeholder='{"option1": "Label 1", "option2": "Label 2"}'
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500">{{ old('options', is_array($setting->options) ? json_encode($setting->options) : $setting->options) }}</textarea>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $setting->is_active) ? 'checked' : '' }}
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
                            class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 hover:scale-105 transition-all duration-200 font-semibold shadow-lg">
                        Update Setting
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('type').addEventListener('change', function() {
            const fileUpload = document.getElementById('file-upload');
            const selectOptions = document.getElementById('select-options');

            fileUpload.classList.add('hidden');
            selectOptions.classList.add('hidden');

            if (this.value === 'file') {
                fileUpload.classList.remove('hidden');
            } else if (this.value === 'select') {
                selectOptions.classList.remove('hidden');
            }
        });
    </script>
@endsection
