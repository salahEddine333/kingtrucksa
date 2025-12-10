@extends('layouts.admin')

@section('title', __('Edit Payment Method'))

@section('content')
    <div class="min-h-screen bg-gray-50 py-8 max-w-4xl mx-auto">
        <div class="px-4 sm:px-6 lg:px-2">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center">
                    <a href="{{ route('admin.payment-methods.index') }}"
                       class="mr-4 text-gray-400 hover:text-gray-600 transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ __('Edit Payment Method') }}</h1>
                        <p class="mt-2 text-sm text-gray-600">{{ __('Update payment method configuration') }}</p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.payment-methods.update', $paymentMethod) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- Basic Information -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Basic Information') }}</h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="code" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Code') }} *</label>
                                <input type="text" id="code" name="code" value="{{ old('code', $paymentMethod->code) }}" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent @error('code') border-red-500 @enderror">
                                @error('code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Name') }} *</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $paymentMethod->name) }}" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent @error('name') border-red-500 @enderror">
                                @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Description') }}</label>
                            <textarea id="description" name="description" rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent @error('description') border-red-500 @enderror">{{ old('description', $paymentMethod->description) }}</textarea>
                            @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Icon') }}</label>
                            <div class="flex items-center space-x-4 rtl:space-x-reverse">
                                <div class="flex-shrink-0">
                                    <div id="icon-preview" class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-300">
                                        @if($paymentMethod->icon)
                                            <img src="{{ asset('storage/' . $paymentMethod->icon) }}" alt="{{ $paymentMethod->name }}"
                                                 class="w-full h-full object-cover rounded-lg">
                                        @else
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <input type="file" id="icon" name="icon" accept="image/*"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent @error('icon') border-red-500 @enderror">
                                    <p class="mt-1 text-xs text-gray-500">{{ __('PNG, JPG, GIF up to 2MB. Leave empty to keep current icon.') }}</p>
                                </div>
                            </div>
                            @error('icon')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Fee Configuration -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Fee Configuration') }}</h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="fee_percentage" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Percentage Fee (%)') }}</label>
                                <input type="number" id="fee_percentage" name="fee_percentage" value="{{ old('fee_percentage', $paymentMethod->fee_percentage) }}"
                                       min="0" max="100" step="0.01"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent @error('fee_percentage') border-red-500 @enderror">
                                @error('fee_percentage')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="fee_fixed" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Fixed Fee (SAR)') }}</label>
                                <input type="number" id="fee_fixed" name="fee_fixed" value="{{ old('fee_fixed', $paymentMethod->fee_fixed) }}"
                                       min="0" step="0.01"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent @error('fee_fixed') border-red-500 @enderror">
                                @error('fee_fixed')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Currency Support -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Supported Currencies') }}</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($supportedCurrencies as $currency)
                                <label class="flex items-center">
                                    <input type="checkbox" name="supported_currencies[]" value="{{ $currency }}"
                                           {{ in_array($currency, old('supported_currencies', $paymentMethod->supported_currencies ?? [])) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-saudi-600 focus:ring-saudi-500">
                                    <span class="ltr:ml-2 rtl:mr-2 text-sm text-gray-700">{{ $currency }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Gateway Configuration (Moyasar) -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200" id="gateway-config-section" style="display: none;">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Gateway Configuration') }}</h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <p class="text-sm text-blue-900">{{ __('Configure API keys and settings for this payment gateway.') }}</p>
                        </div>

                        <div class="flex items-center">
                            <label class="flex items-center">
                                <input type="checkbox" name="configuration[use_iframe]" value="1" {{ old('configuration.use_iframe', $paymentMethod->configuration['use_iframe'] ?? false) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-saudi-600 focus:ring-saudi-500">
                                <span class="ltr:ml-2 rtl:mr-2 text-sm text-gray-700">{{ __('Use iFrame Mode (for Moyasar SDK 1.14+)') }}</span>
                            </label>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="config-public-key" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Public/Publishable Key') }}</label>
                                <input type="password" id="config-public-key" name="configuration[publishable_key]" value="{{ old('configuration.publishable_key', $paymentMethod->configuration['publishable_key'] ?? '') }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent @error('configuration.publishable_key') border-red-500 @enderror">
                                @error('configuration.publishable_key')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">{{ __('Your public/publishable API key from the payment gateway') }}</p>
                            </div>

                            <div>
                                <label for="config-secret-key" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Secret Key') }}</label>
                                <input type="password" id="config-secret-key" name="configuration[secret_key]" value="{{ old('configuration.secret_key') }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent @error('configuration.secret_key') border-red-500 @enderror">
                                @error('configuration.secret_key')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">{{ __('Your secret API key (leave empty to keep current value)') }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="configuration[enable_credit_card]" value="1" {{ old('configuration.enable_credit_card', $paymentMethod->configuration['enable_credit_card'] ?? false) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-saudi-600 focus:ring-saudi-500">
                                <span class="ltr:ml-2 rtl:mr-2 text-sm text-gray-700">{{ __('Credit Card') }}</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="configuration[enable_apple_pay]" value="1" {{ old('configuration.enable_apple_pay', $paymentMethod->configuration['enable_apple_pay'] ?? false) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-saudi-600 focus:ring-saudi-500">
                                <span class="ltr:ml-2 rtl:mr-2 text-sm text-gray-700">{{ __('Apple Pay') }}</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="configuration[enable_stc_pay]" value="1" {{ old('configuration.enable_stc_pay', $paymentMethod->configuration['enable_stc_pay'] ?? false) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-saudi-600 focus:ring-saudi-500">
                                <span class="ltr:ml-2 rtl:mr-2 text-sm text-gray-700">{{ __('STC Pay') }}</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Settings -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Settings') }}</h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Sort Order') }}</label>
                                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $paymentMethod->sort_order) }}"
                                       min="0"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent @error('sort_order') border-red-500 @enderror">
                                @error('sort_order')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center">
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $paymentMethod->is_active) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-saudi-600 focus:ring-saudi-500">
                                    <span class="ltr:ml-2 rtl:mr-2 text-sm text-gray-700">{{ __('Active') }}</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Existing Translations -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('Translations') }}</h3>
                            <button type="button" id="add-translation"
                                    class="text-sm text-saudi-600 hover:text-saudi-700 font-medium">
                                {{ __('+ Add Translation') }}
                            </button>
                        </div>
                    </div>
                    <div class="p-6">
                        <div id="translations-container" class="space-y-6">
                            @foreach($paymentMethod->translations as $index => $translation)
                                <div class="translation-item border border-gray-200 rounded-lg p-4">
                                    <div class="flex items-center justify-between mb-4">
                                        <h4 class="text-sm font-medium text-gray-900">{{ __('Translation') }} - {{ strtoupper($translation->locale) }}</h4>
                                        <button type="button" class="remove-translation text-red-600 hover:text-red-700">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Language') }}</label>
                                            <select name="translations[{{ $index }}][locale]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent">
                                                <option value="en" {{ $translation->locale === 'en' ? 'selected' : '' }}>English</option>
                                                <option value="ar" {{ $translation->locale === 'ar' ? 'selected' : '' }}>العربية</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Name') }}</label>
                                            <input type="text" name="translations[{{ $index }}][name]" value="{{ $translation->name }}"
                                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent">
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Description') }}</label>
                                        <textarea name="translations[{{ $index }}][description]" rows="2"
                                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent">{{ $translation->description }}</textarea>
                                    </div>
                                    <div class="mt-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Instructions') }}</label>
                                        <textarea name="translations[{{ $index }}][instructions]" rows="3"
                                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent">{{ $translation->instructions }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end space-x-4 rtl:space-x-reverse">
                    <a href="{{ route('admin.payment-methods.index') }}"
                       class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors duration-200">
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit"
                            class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                        {{ __('Update Payment Method') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Translation Template -->
    <template id="translation-template">
        <div class="translation-item border border-gray-200 rounded-lg p-4">
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-sm font-medium text-gray-900">{{ __('Translation') }}</h4>
                <button type="button" class="remove-translation text-red-600 hover:text-red-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Language') }}</label>
                    <select name="translations[INDEX][locale]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent">
                        <option value="en">English</option>
                        <option value="ar">العربية</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Name') }}</label>
                    <input type="text" name="translations[INDEX][name]"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent">
                </div>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Description') }}</label>
                <textarea name="translations[INDEX][description]" rows="2"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent"></textarea>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Instructions') }}</label>
                <textarea name="translations[INDEX][instructions]" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-saudi-500 focus:border-transparent"></textarea>
            </div>
        </div>
    </template>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let translationIndex = {{ $paymentMethod->translations->count() }};
        const codeInput = document.getElementById('code');
        const gatewayConfigSection = document.getElementById('gateway-config-section');

        function toggleGatewayConfig() {
            const code = codeInput.value.toLowerCase();
            if (['moyasar', 'paytabs', 'tap_payments', 'paymob'].includes(code)) {
                gatewayConfigSection.style.display = 'block';
            } else {
                gatewayConfigSection.style.display = 'none';
            }
        }

        codeInput.addEventListener('change', toggleGatewayConfig);
        codeInput.addEventListener('keyup', toggleGatewayConfig);
        toggleGatewayConfig();

        // Icon preview
        const iconInput = document.getElementById('icon');
        const iconPreview = document.getElementById('icon-preview');

        iconInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    iconPreview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover rounded-lg">`;
                };
                reader.readAsDataURL(file);
            }
        });

        // Add translation
        document.getElementById('add-translation').addEventListener('click', function() {
            const template = document.getElementById('translation-template');
            const container = document.getElementById('translations-container');
            const clone = template.content.cloneNode(true);

            const html = clone.querySelector('.translation-item').outerHTML.replace(/INDEX/g, translationIndex);
            container.insertAdjacentHTML('beforeend', html);

            translationIndex++;

            container.lastElementChild.querySelector('.remove-translation').addEventListener('click', function() {
                this.closest('.translation-item').remove();
            });
        });

        document.querySelectorAll('.remove-translation').forEach(button => {
            button.addEventListener('click', function() {
                this.closest('.translation-item').remove();
            });
        });
    });
</script>
