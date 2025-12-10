@extends('layouts.app')

@section('content')
    @php
        $pageMetadata = [
            'title' => __('seo.register_title'),
            'description' => __('seo.register_description'),
            'keywords' => __('seo.register_description'),
            'image' => '/public/logo.png'
        ];
    @endphp

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-white flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-green-600 rounded-xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ __('seo.register_h1') }}</h1>
                <h2 class="text-lg font-semibold text-gray-700">{{ __('auth.create_account') }}</h2>
                <p class="text-gray-600 mt-2">{{ __('auth.join_us_today') }}</p>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                <form method="POST" action="{{ route('register') }}" id="registrationForm" class="space-y-6">
                    @csrf

                    <!-- User Type -->
                    <div>
                        <label for="user_type" class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ __('auth.user_type') }}
                        </label>
                        <select id="user_type" name="user_type" required onchange="toggleCompanyField()"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 @error('user_type') border-red-500 ring-2 ring-red-200 @enderror">
                            <option value="">{{ __('auth.select_user_type') }}</option>
                            <option value="individual" {{ old('user_type') == 'individual' ? 'selected' : '' }}>{{ __('auth.individual') }}</option>
                            <option value="company" {{ old('user_type') == 'company' ? 'selected' : '' }}>{{ __('auth.company') }}</option>
                        </select>
                        @error('user_type')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Full Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ __('auth.full_name') }}
                        </label>
                        <div class="relative">
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 @error('name') border-red-500 ring-2 ring-red-200 @enderror"
                                   placeholder="{{ __('auth.enter_full_name') }}">
                            <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'left-0 pl-3' : 'right-0 pr-3' }} flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        </div>
                        @error('name')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Company Name (Hidden by default) -->
                    <div id="company_name_field" style="display: none;">
                        <label for="company_name" class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ __('auth.company_name') }}
                        </label>
                        <div class="relative">
                            <input id="company_name" type="text" name="company_name" value="{{ old('company_name') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 @error('company_name') border-red-500 ring-2 ring-red-200 @enderror"
                                   placeholder="{{ __('auth.enter_company_name') }}">
                            <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'left-0 pl-3' : 'right-0 pr-3' }} flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                        </div>
                        @error('company_name')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Identity Number and Version -->
                    <div class="grid grid-cols-4 gap-4">
                        <div class="col-span-3">
                            <label for="identity_number" class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('auth.identity_number') }}
                            </label>
                            <input id="identity_number" type="text" name="identity_number" value="{{ old('identity_number') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 @error('identity_number') border-red-500 ring-2 ring-red-200 @enderror"
                                   placeholder="1234567890">
                            @error('identity_number')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        <div class="col-span-1">
                            <label for="version_number" class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('auth.version') }}
                            </label>
                            <input id="version_number" type="text" name="version_number" value="{{ old('version_number') }}" required maxlength="2"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 @error('version_number') border-red-500 ring-2 ring-red-200 @enderror"
                                   placeholder="01">
                            @error('version_number')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ __('auth.phone_number') }}
                        </label>
                        <div class="flex flex-row rtl:flex-row-reverse p-1 rounded-xl border border-gray-300 focus-within:ring-2 focus-within:ring-emerald-500 focus-within:border-transparent transition-all duration-200 @error('phone') border-red-500 ring-2 ring-red-200 @enderror">
                            <!-- Country Selector -->
                            <div class="relative">
                                <select id="country_code" name="country_code"
                                        class="h-full bg-transparent rounded-l-xl border-r rtl:rounded-r-xl rtl:border-l border-gray-300 bg-gray-50 px-3 py-3 text-gray-700 focus:outline-none focus:ring-0 focus:border-gray-300 min-w-[120px] rtl:text-left">
                                    <option value="+966" data-flag="🇸🇦" {{ old('country_code', '+966') == '+966' ? 'selected' : '' }}>🇸🇦 +966</option>
                                    <option value="+971" data-flag="🇦🇪" {{ old('country_code') == '+971' ? 'selected' : '' }}>🇦🇪 +971</option>
                                    <option value="+965" data-flag="🇰🇼" {{ old('country_code') == '+965' ? 'selected' : '' }}>🇰🇼 +965</option>
                                    <option value="+973" data-flag="🇧🇭" {{ old('country_code') == '+973' ? 'selected' : '' }}>🇧🇭 +973</option>
                                    <option value="+974" data-flag="🇶🇦" {{ old('country_code') == '+974' ? 'selected' : '' }}>🇶🇦 +974</option>
                                    <option value="+968" data-flag="🇴🇲" {{ old('country_code') == '+968' ? 'selected' : '' }}>🇴🇲 +968</option>
                                    <option value="+1" data-flag="🇺🇸" {{ old('country_code') == '+1' ? 'selected' : '' }}>🇺🇸 +1</option>
                                    <option value="+44" data-flag="🇬🇧" {{ old('country_code') == '+44' ? 'selected' : '' }}>🇬🇧 +44</option>
                                    <option value="+33" data-flag="🇫🇷" {{ old('country_code') == '+33' ? 'selected' : '' }}>🇫🇷 +33</option>
                                    <option value="+49" data-flag="🇩🇪" {{ old('country_code') == '+49' ? 'selected' : '' }}>🇩🇪 +49</option>
                                    <option value="+86" data-flag="🇨🇳" {{ old('country_code') == '+86' ? 'selected' : '' }}>🇨🇳 +86</option>
                                    <option value="+91" data-flag="🇮🇳" {{ old('country_code') == '+91' ? 'selected' : '' }}>🇮🇳 +91</option>
                                    <option value="+81" data-flag="🇯🇵" {{ old('country_code') == '+81' ? 'selected' : '' }}>🇯🇵 +81</option>
                                    <option value="+82" data-flag="🇰🇷" {{ old('country_code') == '+82' ? 'selected' : '' }}>🇰🇷 +82</option>
                                    <option value="+55" data-flag="🇧🇷" {{ old('country_code') == '+55' ? 'selected' : '' }}>🇧🇷 +55</option>
                                    <option value="+52" data-flag="🇲🇽" {{ old('country_code') == '+52' ? 'selected' : '' }}>🇲🇽 +52</option>
                                    <option value="+61" data-flag="🇦🇺" {{ old('country_code') == '+61' ? 'selected' : '' }}>🇦🇺 +61</option>
                                    <option value="+7" data-flag="🇷🇺" {{ old('country_code') == '+7' ? 'selected' : '' }}>🇷🇺 +7</option>
                                    <option value="+90" data-flag="🇹🇷" {{ old('country_code') == '+90' ? 'selected' : '' }}>🇹🇷 +90</option>
                                    <option value="+20" data-flag="🇪🇬" {{ old('country_code') == '+20' ? 'selected' : '' }}>🇪🇬 +20</option>
                                    <option value="+212" data-flag="🇲🇦" {{ old('country_code') == '+212' ? 'selected' : '' }}>🇲🇦 +212</option>
                                    <option value="+213" data-flag="🇩🇿" {{ old('country_code') == '+213' ? 'selected' : '' }}>🇩🇿 +213</option>
                                    <option value="+216" data-flag="🇹🇳" {{ old('country_code') == '+216' ? 'selected' : '' }}>🇹🇳 +216</option>
                                    <option value="+218" data-flag="🇱🇾" {{ old('country_code') == '+218' ? 'selected' : '' }}>🇱🇾 +218</option>
                                    <option value="+249" data-flag="🇸🇩" {{ old('country_code') == '+249' ? 'selected' : '' }}>🇸🇩 +249</option>
                                    <option value="+962" data-flag="🇯🇴" {{ old('country_code') == '+962' ? 'selected' : '' }}>🇯🇴 +962</option>
                                    <option value="+961" data-flag="🇱🇧" {{ old('country_code') == '+961' ? 'selected' : '' }}>🇱🇧 +961</option>
                                    <option value="+963" data-flag="🇸🇾" {{ old('country_code') == '+963' ? 'selected' : '' }}>🇸🇾 +963</option>
                                    <option value="+964" data-flag="🇮🇶" {{ old('country_code') == '+964' ? 'selected' : '' }}>🇮🇶 +964</option>
                                    <option value="+98" data-flag="🇮🇷" {{ old('country_code') == '+98' ? 'selected' : '' }}>🇮🇷 +98</option>
                                </select>
                            </div>

                            <!-- Phone Number Input -->
                            <div class="flex-1 relative">
                                <input id="phone" type="tel" name="phone_number" value="{{ old('phone_number') }}" required
                                       class="w-full h-full px-4 py-3 {{ app()->getLocale() == 'ar' ? 'rounded-l-xl' : 'rounded-r-xl' }} border-0 focus:outline-none focus:ring-0 transition-all duration-200"
                                       placeholder="{{ old('country_code', '+966') == '+966' ? '501234567' : '1234567890' }}">
                                <input type="hidden" id="full_phone" name="phone" value="{{ old('phone') }}">
                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'left-0 pl-3' : 'right-0 pr-3' }} rtl:right-0 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        @error('phone')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ __('auth.password_6_digits') }}
                        </label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required maxlength="6" pattern="\d{6}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 font-mono text-center text-lg tracking-widest @error('password') border-red-500 ring-2 ring-red-200 @enderror"
                                   placeholder="••••••">
                            <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'left-0 pl-3' : 'right-0 pr-3' }} flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                        </div>
                        @error('password')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ __('auth.confirm_password') }}
                        </label>
                        <div class="relative">
                            <input id="password_confirmation" type="password" name="password_confirmation" required maxlength="6" pattern="\d{6}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 font-mono text-center text-lg tracking-widest"
                                   placeholder="••••••">
                            <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'left-0 pl-3' : 'right-0 pr-3' }} flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Terms & Policy Acceptance -->
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <input id="accept_terms_policy" type="checkbox" name="accept_terms_policy" value="1" required
                                   class="mt-1 h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 @error('accept_terms_policy') border-red-500 @enderror">
                            <label for="accept_terms_policy" class="ltr:ml-3 rtl:mr-3 block text-sm text-gray-700">
                                {{ __('auth.accept_terms_policy') }}
                                <a href="{{ route('terms.policy') }}" target="_blank" class="text-emerald-600 hover:text-emerald-500 font-semibold transition-colors">
                                    {{ __('auth.view_terms_policy') }}
                                </a>
                            </label>
                        </div>
                        @error('accept_terms_policy')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-gradient-to-r from-emerald-500 to-green-600 text-white py-3 px-4 rounded-xl hover:from-emerald-600 hover:to-green-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition-all duration-200 font-semibold text-lg shadow-lg hover:shadow-xl transform hover:scale-105">
                        {{ __('auth.create_account') }}
                    </button>

                    <!-- Links -->
                    <div class="text-center">
                        <p class="text-sm text-gray-600">
                            {{ __('auth.already_have_account') }}
                            <a href="{{ route('login') }}" class="text-emerald-600 hover:text-emerald-500 font-semibold transition-colors">
                                {{ __('auth.sign_in') }}
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleCompanyField() {
            const userType = document.getElementById('user_type').value;
            const companyField = document.getElementById('company_name_field');
            const companyInput = document.getElementById('company_name');

            if (userType === 'company') {
                companyField.style.display = 'block';
                companyInput.required = true;
            } else {
                companyField.style.display = 'none';
                companyInput.required = false;
                companyInput.value = '';
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleCompanyField();
        });

        // Restrict password inputs to numbers only
        document.getElementById('password').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        document.getElementById('password_confirmation').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Restrict identity and version numbers to digits only
        document.getElementById('identity_number').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        document.getElementById('version_number').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Phone number handling
        const countryCodeSelect = document.getElementById('country_code');
        const phoneInput = document.getElementById('phone');
        const fullPhoneInput = document.getElementById('full_phone');

        function updatePhonePlaceholder() {
            const countryCode = countryCodeSelect.value;
            const placeholders = {
                '+966': '501234567',
                '+971': '501234567',
                '+965': '12345678',
                '+973': '12345678',
                '+974': '12345678',
                '+968': '12345678',
                '+1': '2025551234',
                '+44': '7700900123',
                '+33': '123456789',
                '+49': '1234567890',
                '+86': '13812345678',
                '+91': '9876543210',
                '+81': '9012345678',
                '+82': '1012345678',
                '+55': '11987654321',
                '+52': '5512345678',
                '+61': '412345678',
                '+7': '9123456789',
                '+90': '5321234567',
                '+20': '1012345678',
                '+212': '612345678',
                '+213': '551234567',
                '+216': '12345678',
                '+218': '912345678',
                '+249': '912345678',
                '+962': '791234567',
                '+961': '71234567',
                '+963': '912345678',
                '+964': '7901234567',
                '+98': '9123456789'
            };
            phoneInput.placeholder = placeholders[countryCode] || '1234567890';
        }

        function updateFullPhone() {
            const countryCode = countryCodeSelect.value;
            const phoneNumber = phoneInput.value.replace(/[^0-9]/g, '');
            fullPhoneInput.value = phoneNumber ? countryCode + phoneNumber : '';
        }

        countryCodeSelect.addEventListener('change', function() {
            updatePhonePlaceholder();
            updateFullPhone();
        });

        phoneInput.addEventListener('input', function(e) {
            // Only allow numbers
            this.value = this.value.replace(/[^0-9]/g, '');
            updateFullPhone();
        });

        // Initialize
        updatePhonePlaceholder();
        updateFullPhone();
    </script>
@endsection
