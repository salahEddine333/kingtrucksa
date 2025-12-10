@extends('layouts.admin')

@section('content')
    <div class="max-w-4xl mx-auto mt-8">
        <div class="bg-white shadow rounded-lg">
            <!-- Header -->
            <div class="px-6 py-4 bg-gradient-to-r from-primary to-blue-600">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">{{ __('subscription_plans.create.add_new_plan') }}</h1>
                        <p class="text-gray-500 mt-1">{{ __('subscription_plans.create.create_new_subscription_plan') }}</p>
                    </div>
                    <a href="{{ route('admin.plans.index') }}"
                       class="inline-flex items-center justify-center rounded-md border border-transparent bg-red-600 hover:bg-red-700 transition duration-200 px-4 py-2 text-sm font-medium text-white shadow-sm  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto">
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        {{ __('subscription_plans.create.cancel') }}
                    </a>
                </div>
            </div>

            <!-- Form -->
            <div class="px-6 py-6">
                <form action="{{ route('admin.plans.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Basic Information -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __('subscription_plans.create.basic_information') }}</h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Plan Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('subscription_plans.create.plan_name') }} <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}"
                                       class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 rounded-md @error('name') border-red-300 @enderror"
                                       required>
                                @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Slug -->
                            <div>
                                <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('subscription_plans.create.slug') }}
                                </label>
                                <input type="text" name="slug" id="slug" value="{{ old('slug') }}"
                                       class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 rounded-md @error('slug') border-red-300 @enderror">
                                <p class="mt-1 text-xs text-gray-500">{{ __('subscription_plans.create.auto_generated_if_empty') }}</p>
                                @error('slug')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mt-6">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('subscription_plans.create.description') }}
                            </label>
                            <textarea name="description" id="description" rows="3"
                                      class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 rounded-md @error('description') border-red-300 @enderror">{{ old('description') }}</textarea>
                            @error('description')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Number of Documents -->
                        <div class="mt-6">
                            <label for="n_docs" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('subscription_plans.create.allowed_documents_count') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="n_docs" id="n_docs" value="{{ old('n_docs', 0) }}" min="0"
                                   class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 rounded-md @error('n_docs') border-red-300 @enderror"
                                   required>
                            @error('n_docs')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Features -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __('subscription_plans.create.features') }}</h2>

                        <div id="features-container">
                            <div class="feature-item flex items-center space-x-2 rtl:space-x-reverse mb-3">
                                <input type="text" name="features[]" placeholder="{{ __('subscription_plans.create.enter_plan_feature') }}"
                                       class="flex-1 shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 rounded-md">
                                <button type="button" onclick="removeFeature(this)"
                                        class="px-3 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 text-sm">
                                    {{ __('subscription_plans.create.delete') }}
                                </button>
                            </div>
                        </div>

                        <button type="button" onclick="addFeature()"
                                class="mt-3 inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            {{ __('subscription_plans.create.add_feature') }}
                        </button>
                    </div>

                    <!-- Pricing -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __('subscription_plans.create.pricing') }}</h2>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Monthly Price -->
                            <div>
                                <label for="monthly_price" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('subscription_plans.create.monthly_price') }}
                                </label>
                                <input type="number" name="monthly_price" id="monthly_price" value="{{ old('monthly_price') }}"
                                       step="0.01" min="0"
                                       class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 rounded-md @error('monthly_price') border-red-300 @enderror">
                                @error('monthly_price')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Annual Price -->
                            <div>
                                <label for="annual_price" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('subscription_plans.create.annual_price') }}
                                </label>
                                <input type="number" name="annual_price" id="annual_price" value="{{ old('annual_price') }}"
                                       step="0.01" min="0"
                                       class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 rounded-md @error('annual_price') border-red-300 @enderror">
                                @error('annual_price')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Lifetime Price -->
                            <div>
                                <label for="lifetime_price" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('subscription_plans.create.lifetime_price') }}
                                </label>
                                <input type="number" name="lifetime_price" id="lifetime_price" value="{{ old('lifetime_price') }}"
                                       step="0.01" min="0"
                                       class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 rounded-md @error('lifetime_price') border-red-300 @enderror">
                                @error('lifetime_price')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <!-- Discount Percentage -->
                            <div>
                                <label for="discount_percentage" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('subscription_plans.create.discount_percentage') }}
                                </label>
                                <input type="number" name="discount_percentage" id="discount_percentage" value="{{ old('discount_percentage') }}"
                                       step="0.01" min="0" max="100"
                                       class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 rounded-md @error('discount_percentage') border-red-300 @enderror">
                                <p class="mt-1 text-xs text-gray-500">{{ __('subscription_plans.create.discount_percentage_hint') }}</p>
                                @error('discount_percentage')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Price per Document -->
                            <div>
                                <label for="price_per_document" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('subscription_plans.create.price_per_document') }}
                                </label>
                                <input type="number" name="price_per_document" id="price_per_document" value="{{ old('price_per_document') }}"
                                       step="0.01" min="0"
                                       class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 rounded-md @error('price_per_document') border-red-300 @enderror">
                                @error('price_per_document')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Validity Days -->
                        <div class="mt-6">
                            <label for="validity_days" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('subscription_plans.create.validity_days') }}
                            </label>
                            <input type="number" name="validity_days" id="validity_days" value="{{ old('validity_days') }}"
                                   min="0"
                                   class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 rounded-md @error('validity_days') border-red-300 @enderror">
                            @error('validity_days')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Settings -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __('subscription_plans.create.settings') }}</h2>

                        <div class="space-y-4">
                            <!-- Is Free -->
                            <div class="flex items-center">
                                <input type="checkbox" name="is_free" id="is_free" value="1" {{ old('is_free') ? 'checked' : '' }}
                                class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                                <label for="is_free" class="rtl:mr-2 ltr:ml-2 block text-sm text-gray-900">
                                    {{ __('subscription_plans.create.free_plan') }}
                                </label>
                            </div>

                            <!-- Recommended -->
                            <div class="flex items-center">
                                <input type="checkbox" name="recommended" id="recommended" value="1" {{ old('recommended') ? 'checked' : '' }}
                                class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                                <label for="recommended" class="rtl:mr-2 ltr:ml-2 block text-sm text-gray-900">
                                    {{ __('subscription_plans.create.recommended_plan') }}
                                </label>
                            </div>

                            <!-- Is Active -->
                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                                class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                                <label for="is_active" class="rtl:mr-2 ltr:ml-2 block text-sm text-gray-900">
                                    {{ __('subscription_plans.create.active_plan') }}
                                </label>
                            </div>

                            <!-- Is Enterprise -->
                            <div class="flex items-center">
                                <input type="checkbox" name="is_enterprise" id="is_enterprise" value="1" {{ old('is_enterprise') ? 'checked' : '' }}
                                class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                                <label for="is_enterprise" class="rtl:mr-2 ltr:ml-2 block text-sm text-gray-900">
                                    {{ __('subscription_plans.create.enterprise_plan') }}
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 rtl:space-x-reverse pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.plans.index') }}"
                           class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors duration-200">
                            {{ __('subscription_plans.create.cancel') }}
                        </a>
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-md border border-transparent bg-blue-600 hover:bg-blue-700 transition duration-200 px-4 py-2 text-sm font-medium text-white shadow-sm  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto">
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            {{ __('subscription_plans.create.create_plan') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function addFeature() {
            const container = document.getElementById('features-container');
            const featureItem = document.createElement('div');
            featureItem.className = 'feature-item flex items-center space-x-2 rtl:space-x-reverse mb-3';
            featureItem.innerHTML = `
        <input type="text" name="features[]" placeholder="{{ __('subscription_plans.create.enter_plan_feature') }}"
               class="flex-1 shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 rounded-md">
        <button type="button" onclick="removeFeature(this)"
                class="px-3 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 text-sm">
            {{ __('subscription_plans.create.delete') }}
            </button>
`;
            container.appendChild(featureItem);
        }

        function removeFeature(button) {
            const container = document.getElementById('features-container');
            if (container.children.length > 1) {
                button.parentElement.remove();
            }
        }
    </script>
@endsection
