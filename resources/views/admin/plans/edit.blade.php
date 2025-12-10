@extends('layouts.admin')

@section('content')
    @php
        $features = is_array($plan->features) ? $plan->features : json_decode($plan->features, true) ?? [];
    @endphp

    <div class="max-w-4xl mx-auto mt-8">
        <div class="bg-white shadow rounded-lg">
            <!-- Header -->
            <div class="px-6 py-4 bg-gradient-to-r from-accent to-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">{{ __('subscription_plans.edit.title') }}</h1>
                        <p class="text-gray-500 mt-1">{{ $plan->name }}</p>
                    </div>
                    <a href="{{ route('admin.plans.show', $plan) }}"
                       class="inline-flex items-center justify-center rounded-md border border-transparent bg-gray-600 hover:bg-gray-700 transition duration-200 px-4 py-2 text-sm font-medium text-white shadow-sm  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto">
                        {{ __('subscription_plans.edit.view_plan') }}
                    </a>
                </div>
            </div>

            <!-- Form -->
            <div class="p-6">
                <form action="{{ route('admin.plans.update', $plan) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Basic Information -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __('subscription_plans.edit.basic_info') }}</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- Plan Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('subscription_plans.edit.plan_name') }} <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       name="name"
                                       id="name"
                                       value="{{ old('name', $plan->name) }}"
                                       required
                                       class="shadow-sm focus:ring-accent focus:border-accent block w-full sm:text-sm border-gray-300 rounded-md @error('name') border-red-300 @enderror">
                                @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Slug -->
                            <div>
                                <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('subscription_plans.edit.slug') }}
                                </label>
                                <input type="text"
                                       name="slug"
                                       id="slug"
                                       value="{{ old('slug', $plan->slug) }}"
                                       class="shadow-sm focus:ring-accent focus:border-accent block w-full sm:text-sm border-gray-300 rounded-md @error('slug') border-red-300 @enderror">
                                @error('slug')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Pricing -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __('subscription_plans.edit.pricing') ?? 'Pricing' }}</h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                            <!-- Monthly Price -->
                            <div>
                                <label for="monthly_price" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('subscription_plans.edit.monthly_price') }}
                                </label>
                                <input type="number"
                                       name="monthly_price"
                                       id="monthly_price"
                                       value="{{ old('monthly_price', $plan->monthly_price) }}"
                                       step="0.01"
                                       min="0"
                                       class="shadow-sm focus:ring-accent focus:border-accent block w-full sm:text-sm border-gray-300 rounded-md @error('monthly_price') border-red-300 @enderror">
                                @error('monthly_price')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Annual Price -->
                            <div>
                                <label for="annual_price" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('subscription_plans.edit.annual_price') }}
                                </label>
                                <input type="number"
                                       name="annual_price"
                                       id="annual_price"
                                       value="{{ old('annual_price', $plan->annual_price) }}"
                                       step="0.01"
                                       min="0"
                                       class="shadow-sm focus:ring-accent focus:border-accent block w-full sm:text-sm border-gray-300 rounded-md @error('annual_price') border-red-300 @enderror">
                                @error('annual_price')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Lifetime Price -->
                            <div>
                                <label for="lifetime_price" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('subscription_plans.edit.lifetime_price') }}
                                </label>
                                <input type="number"
                                       name="lifetime_price"
                                       id="lifetime_price"
                                       value="{{ old('lifetime_price', $plan->lifetime_price) }}"
                                       step="0.01"
                                       min="0"
                                       class="shadow-sm focus:ring-accent focus:border-accent block w-full sm:text-sm border-gray-300 rounded-md @error('lifetime_price') border-red-300 @enderror">
                                @error('lifetime_price')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <!-- Discount Percentage -->
                            <div>
                                <label for="discount_percentage" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('subscription_plans.edit.discount_percentage') }}
                                </label>
                                <input type="number"
                                       name="discount_percentage"
                                       id="discount_percentage"
                                       value="{{ old('discount_percentage', $plan->discount_percentage) }}"
                                       step="0.01"
                                       min="0"
                                       max="100"
                                       class="shadow-sm focus:ring-accent focus:border-accent block w-full sm:text-sm border-gray-300 rounded-md @error('discount_percentage') border-red-300 @enderror">
                                <p class="mt-1 text-xs text-gray-500">{{ __('subscription_plans.edit.discount_percentage_hint') }}</p>
                                @error('discount_percentage')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Price per Document -->
                            <div>
                                <label for="price_per_document" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('subscription_plans.edit.price_per_document') }}
                                </label>
                                <input type="number"
                                       name="price_per_document"
                                       id="price_per_document"
                                       value="{{ old('price_per_document', $plan->price_per_document) }}"
                                       step="0.01"
                                       min="0"
                                       class="shadow-sm focus:ring-accent focus:border-accent block w-full sm:text-sm border-gray-300 rounded-md @error('price_per_document') border-red-300 @enderror">
                                @error('price_per_document')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Validity Days -->
                        <div class="mt-6">
                            <label for="validity_days" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('subscription_plans.edit.validity_days') }}
                            </label>
                            <input type="number"
                                   name="validity_days"
                                   id="validity_days"
                                   value="{{ old('validity_days', $plan->validity_days) }}"
                                   min="0"
                                   class="shadow-sm focus:ring-accent focus:border-accent block w-full sm:text-sm border-gray-300 rounded-md @error('validity_days') border-red-300 @enderror">
                            @error('validity_days')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Settings -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __('subscription_plans.edit.settings') }}</h2>
                        <div class="space-y-4">

                            <!-- Is Free -->
                            <div class="flex items-center">
                                <input type="checkbox"
                                       name="is_free"
                                       id="is_free"
                                       value="1"
                                       {{ old('is_free', $plan->is_free) ? 'checked' : '' }}
                                       class="h-4 w-4 text-accent focus:ring-accent border-gray-300 rounded">
                                <label for="is_free" class="rtl:mr-2 ltr:ml-2 block text-sm text-gray-900">
                                    {{ __('subscription_plans.edit.free_plan') }}
                                </label>
                            </div>

                            <!-- Recommended -->
                            <div class="flex items-center">
                                <input type="checkbox"
                                       name="recommended"
                                       id="recommended"
                                       value="1"
                                       {{ old('recommended', $plan->recommended) ? 'checked' : '' }}
                                       class="h-4 w-4 text-accent focus:ring-accent border-gray-300 rounded">
                                <label for="recommended" class="rtl:mr-2 ltr:ml-2 block text-sm text-gray-900">
                                    {{ __('subscription_plans.edit.recommended_plan') }}
                                </label>
                            </div>

                            <!-- Is Active -->
                            <div class="flex items-center">
                                <input type="checkbox"
                                       name="is_active"
                                       id="is_active"
                                       value="1"
                                       {{ old('is_active', $plan->is_active) ? 'checked' : '' }}
                                       class="h-4 w-4 text-accent focus:ring-accent border-gray-300 rounded">
                                <label for="is_active" class="rtl:mr-2 ltr:ml-2 block text-sm text-gray-900">
                                    {{ __('subscription_plans.edit.active_plan') }}
                                </label>
                            </div>

                            <!-- Is Enterprise -->
                            <div class="flex items-center">
                                <input type="checkbox"
                                       name="is_enterprise"
                                       id="is_enterprise"
                                       value="1"
                                       {{ old('is_enterprise', $plan->is_enterprise) ? 'checked' : '' }}
                                       class="h-4 w-4 text-accent focus:ring-accent border-gray-300 rounded">
                                <label for="is_enterprise" class="rtl:mr-2 ltr:ml-2 block text-sm text-gray-900">
                                    {{ __('subscription_plans.edit.enterprise_plan') }}
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Features -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __('subscription_plans.edit.features') }}</h2>
                        <div id="features-container">
                            @if($features && count($features) > 0)
                                @foreach($features as $feature)
                                    <div class="feature-item flex items-center space-x-2 rtl:space-x-reverse mb-3">
                                        <input type="text"
                                               name="features[]"
                                               value="{{ $feature }}"
                                               placeholder="{{ __('subscription_plans.edit.enter_feature') }}"
                                               class="flex-1 shadow-sm focus:ring-accent focus:border-accent block w-full sm:text-sm border-gray-300 rounded-md">
                                        <button type="button"
                                                onclick="removeFeature(this)"
                                                class="px-3 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 text-sm">
                                            {{ __('subscription_plans.edit.delete') }}
                                        </button>
                                    </div>
                                @endforeach
                            @else
                                <div class="feature-item flex items-center space-x-2 rtl:space-x-reverse mb-3">
                                    <input type="text"
                                           name="features[]"
                                           placeholder="{{ __('subscription_plans.edit.enter_feature') }}"
                                           class="flex-1 shadow-sm focus:ring-accent focus:border-accent block w-full sm:text-sm border-gray-300 rounded-md">
                                    <button type="button"
                                            onclick="removeFeature(this)"
                                            class="px-3 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 text-sm hidden">
                                        {{ __('subscription_plans.edit.delete') }}
                                    </button>
                                </div>
                            @endif
                        </div>
                        <button type="button"
                                onclick="addFeature()"
                                class="mt-2 inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm">
                            {{ __('subscription_plans.edit.add_feature') }}
                        </button>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 rtl:space-x-reverse pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.plans.show', $plan) }}"
                           class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent transition-colors duration-200">
                            {{ __('subscription_plans.edit.view_plan') }}
                        </a>
                        <a href="{{ route('admin.plans.index') }}"
                           class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent transition-colors duration-200">
                            {{ __('subscription_plans.edit.cancel') }}
                        </a>
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
                            {{ __('subscription_plans.edit.submit') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Feature Modal -->
    <div id="featureModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 hidden z-50">
        <div class="flex items-center justify-center min-h-screen">
            <div class="bg-white dark:bg-gray-800 rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full sm:p-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">Are you sure?</h3>
                    <div class="mt-2">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            This will delete this feature permanently.
                        </p>
                    </div>
                </div>
                <div class="mt-5 sm:mt-6 flex justify-end space-x-3 rtl:space-x-reverse">
                    <button type="button"
                            onclick="closeFeatureModal()"
                            class="inline-flex justify-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                        {{ __('subscription_plans.edit.cancel') }}
                    </button>
                    <button type="button"
                            onclick="confirmDeleteFeature()"
                            class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-md">
                        {{ __('subscription_plans.edit.delete') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let featureToDelete = null;

        function addFeature() {
            const container = document.getElementById('features-container');
            const featureItem = document.createElement('div');
            featureItem.className = 'feature-item flex items-center space-x-2 rtl:space-x-reverse mb-3';
            featureItem.innerHTML = `
            <input type="text" name="features[]" placeholder="{{ __('subscription_plans.edit.enter_feature') }}" class="flex-1 shadow-sm focus:ring-accent focus:border-accent block w-full sm:text-sm border-gray-300 rounded-md">
            <button type="button" onclick="removeFeature(this)" class="px-3 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 text-sm">
                {{ __('subscription_plans.edit.delete') }}
            </button>
        `;
            container.appendChild(featureItem);
        }

        function removeFeature(button) {
            if (!confirm("{{ __('subscription_plans.edit.confirm_delete_feature') ?? 'Are you sure you want to delete this feature?' }}")) return;
            button.closest('.feature-item').remove();
        }

        function confirmDeleteFeature() {
            if (featureToDelete) {
                featureToDelete.closest('.feature-item').remove();
                closeFeatureModal();
            }
        }

        function closeFeatureModal() {
            document.getElementById('featureModal').classList.add('hidden');
        }
    </script>
@endsection
