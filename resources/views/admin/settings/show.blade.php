@extends('layouts.admin')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-teal-600 to-green-600 px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">{{ $setting->getLabel() }}</h1>
                        <p class="text-teal-100">View setting details</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3 mt-4 sm:mt-0">
                        <a href="{{ route('admin.settings.edit', $setting) }}"
                           class="inline-flex items-center px-6 py-3 bg-white text-teal-600 font-semibold rounded-xl hover:bg-teal-50 transition-all duration-200 shadow-lg text-center justify-center">
                            <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit
                        </a>
                        <a href="{{ route('admin.settings.index') }}"
                           class="inline-flex items-center px-6 py-3 bg-teal-100 text-teal-700 font-semibold rounded-xl hover:bg-teal-200 transition-all duration-200 text-center justify-center">
                            <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back to Settings
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-8 space-y-8">
                <!-- Basic Information Section -->
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Basic Information</h3>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-2">Setting Key</label>
                            <div class="px-4 py-3 bg-white rounded-lg border border-gray-300 text-gray-900 font-mono text-sm">
                                {{ $setting->key }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-2">Type</label>
                            <div class="px-4 py-3 bg-white rounded-lg border border-gray-300">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                {{ ucfirst($setting->type) }}
                            </span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-2">Group</label>
                            <div class="px-4 py-3 bg-white rounded-lg border border-gray-300 text-gray-900 capitalize">
                                {{ $setting->group }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-2">Sort Order</label>
                            <div class="px-4 py-3 bg-white rounded-lg border border-gray-300 text-gray-900">
                                {{ $setting->sort_order }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-2">Status</label>
                            <div class="px-4 py-3 bg-white rounded-lg border border-gray-300">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $setting->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $setting->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-2">Created At</label>
                            <div class="px-4 py-3 bg-white rounded-lg border border-gray-300 text-gray-900">
                                {{ $setting->created_at->format('M d, Y H:i') }}
                            </div>
                        </div>
                    </div>

                    @if($setting->label || $setting->description)
                        <div class="grid grid-cols-1 gap-6 mt-6">
                            @if($setting->label)
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Label</label>
                                    <div class="px-4 py-3 bg-white rounded-lg border border-gray-300 text-gray-900">
                                        {{ $setting->label }}
                                    </div>
                                </div>
                            @endif

                            @if($setting->description)
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Description</label>
                                    <div class="px-4 py-3 bg-white rounded-lg border border-gray-300 text-gray-900 whitespace-pre-wrap">
                                        {{ $setting->description }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Current Value Section -->
                <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
                    <h3 class="text-lg font-semibold text-blue-900 mb-6">Current Value</h3>

                    <div>
                        @if($setting->type === 'boolean')
                            <div class="px-4 py-3 bg-white rounded-lg border border-gray-300">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $setting->getValue() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $setting->getValue() ? 'Yes' : 'No' }}
                            </span>
                            </div>
                        @elseif($setting->type === 'file')
                            <div class="px-4 py-3 bg-white rounded-lg border border-gray-300">
                                @if($setting->getValue())
                                    <a href="{{ Storage::url($setting->getValue()) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-medium inline-flex items-center">
                                        <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        {{ basename($setting->getValue()) }}
                                    </a>
                                @else
                                    <span class="text-gray-500">No file uploaded</span>
                                @endif
                            </div>
                        @elseif($setting->type === 'textarea')
                            <div class="px-4 py-3 bg-white rounded-lg border border-gray-300 text-gray-900 whitespace-pre-wrap break-words">
                                {{ is_array($setting->getValue()) ? implode($setting->getValue()) : $setting->getValue() }}
                            </div>
                        @else
                            <div class="px-4 py-3 bg-white rounded-lg border border-gray-300 text-gray-900 break-words">
                                {{ is_array($setting->getValue()) ? implode(', ', $setting->getValue()) : $setting->getValue() }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Translations Section -->
                <div class="bg-green-50 rounded-xl p-6 border border-green-200">
                    <h3 class="text-lg font-semibold text-green-900 mb-6">Translations</h3>

                    <div class="space-y-6">
                        @forelse($setting->translations as $translation)
                            <div class="bg-white rounded-lg p-6 border border-gray-200">
                                <h4 class="font-semibold text-gray-900 mb-4">
                                    {{ $translation->locale === 'en' ? 'English' : 'العربية' }}
                                </h4>

                                <div class="space-y-4">
                                    <div>
                                        <label class="text-sm font-medium text-gray-600">
                                            {{ $translation->locale === 'en' ? 'Label' : 'التسمية' }}
                                        </label>
                                        <div class="mt-1 px-3 py-2 bg-gray-50 rounded-lg text-gray-900">
                                            {{ $translation->label }}
                                        </div>
                                    </div>

                                    @if($translation->description)
                                        <div>
                                            <label class="text-sm font-medium text-gray-600">
                                                {{ $translation->locale === 'en' ? 'Description' : 'الوصف' }}
                                            </label>
                                            <div class="mt-1 px-3 py-2 bg-gray-50 rounded-lg text-gray-900">
                                                {{ $translation->description }}
                                            </div>
                                        </div>
                                    @endif

                                    @if($translation->value)
                                        <div>
                                            <label class="text-sm font-medium text-gray-600">
                                                {{ $translation->locale === 'en' ? 'Value' : 'القيمة' }}
                                            </label>
                                            <div class="mt-1 px-3 py-2 bg-gray-50 rounded-lg text-gray-900 whitespace-pre-wrap break-words">
                                                {{ is_array($translation->value) ? implode($translation->value) : $translation->value }}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <p class="text-gray-500">No translations available</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Options Section (if applicable) -->
                @if($setting->type === 'select' && $setting->options)
                    <div class="bg-orange-50 rounded-xl p-6 border border-orange-200">
                        <h3 class="text-lg font-semibold text-orange-900 mb-6">Select Options</h3>

                        <div class="bg-white rounded-lg p-4 border border-gray-300">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($setting->options as $key => $label)
                                    <div class="flex items-center p-2 bg-gray-50 rounded">
                                        <span class="font-mono text-sm text-gray-600">{{ $key }}:</span>
                                        <span class="text-gray-900 ml-2">{{ $label }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row sm:justify-end gap-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.settings.edit', $setting) }}"
                       class="px-6 py-3 bg-teal-600 text-white rounded-xl hover:bg-teal-700 hover:scale-105 transition-all duration-200 font-semibold shadow-lg text-center">
                        Edit Setting
                    </a>
                    <a href="{{ route('admin.settings.index') }}"
                       class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition-all duration-200 font-medium text-center">
                        Back to Settings
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
