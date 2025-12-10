@extends('layouts.app')

@section('content')
    @php
        $pageMetadata = [
            'title' => __('seo.login_title'),
            'description' => __('seo.login_description'),
            'keywords' => __('seo.login_description'),
            'image' => '/public/logo.png'
        ];
    @endphp
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-white flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-green-600 rounded-xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ __('seo.login_h1') }}</h1>
                <h2 class="text-lg font-semibold text-gray-700">{{ __('auth.sign_in') }}</h2>
                <p class="text-gray-600 mt-2">{{ __('auth.welcome_back') }}</p>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                <form method="POST" action="{{ route('login') }}" id="loginForm" class="space-y-6">
                    @csrf

                    <!-- Login Field -->
                    <div>
                        <label for="login" class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ __('auth.phone_or_identity') }}
                        </label>
                        <div class="space-y-3">
                            <!-- Phone Input with Country Code -->
                            <div class="flex flex-row p-1 rtl:flex-row-reverse rounded-xl border border-gray-300 focus-within:ring-2 focus-within:ring-emerald-500 focus-within:border-transparent transition-all duration-200 @error('login') border-red-500 ring-2 ring-red-200 @enderror">
                                <!-- Country Selector -->
                                <div class="relative">
                                    <select id="country_code_login"
                                            class="h-full rtl:text-left bg-transparent rounded-l-xl border-r rtl:rounded-r-xl rtl:border-l border-gray-300 bg-gray-50 px-3 py-3 text-gray-700 focus:outline-none focus:ring-0 focus:border-gray-300 min-w-[120px]">
                                        <option value="+966" data-flag="🇸🇦">🇸🇦 +966</option>
                                        <option value="+971" data-flag="🇦🇪">🇦🇪 +971</option>
                                        <option value="+965" data-flag="🇰🇼">🇰🇼 +965</option>
                                        <option value="+973" data-flag="🇧🇭">🇧🇭 +973</option>
                                        <option value="+974" data-flag="🇶🇦">🇶🇦 +974</option>
                                        <option value="+968" data-flag="🇴🇲">🇴🇲 +968</option>
                                        <option value="+1" data-flag="🇺🇸">🇺🇸 +1</option>
                                        <option value="+44" data-flag="🇬🇧">🇬🇧 +44</option>
                                        <option value="+33" data-flag="🇫🇷">🇫🇷 +33</option>
                                        <option value="+49" data-flag="🇩🇪">🇩🇪 +49</option>
                                        <option value="+86" data-flag="🇨🇳">🇨🇳 +86</option>
                                        <option value="+91" data-flag="🇮🇳">🇮🇳 +91</option>
                                        <option value="+81" data-flag="🇯🇵">🇯🇵 +81</option>
                                        <option value="+82" data-flag="🇰🇷">🇰🇷 +82</option>
                                        <option value="+55" data-flag="🇧🇷">🇧🇷 +55</option>
                                        <option value="+52" data-flag="🇲🇽">🇲🇽 +52</option>
                                        <option value="+61" data-flag="🇦🇺">🇦🇺 +61</option>
                                        <option value="+7" data-flag="🇷🇺">🇷🇺 +7</option>
                                        <option value="+90" data-flag="🇹🇷">🇹🇷 +90</option>
                                        <option value="+20" data-flag="🇪🇬">🇪🇬 +20</option>
                                        <option value="+212" data-flag="🇲🇦">🇲🇦 +212</option>
                                        <option value="+213" data-flag="🇩🇿">🇩🇿 +213</option>
                                        <option value="+216" data-flag="🇹🇳">🇹🇳 +216</option>
                                        <option value="+218" data-flag="🇱🇾">🇱🇾 +218</option>
                                        <option value="+249" data-flag="🇸🇩">🇸🇩 +249</option>
                                        <option value="+962" data-flag="🇯🇴">🇯🇴 +962</option>
                                        <option value="+961" data-flag="🇱🇧">🇱🇧 +961</option>
                                        <option value="+963" data-flag="🇸🇾">🇸🇾 +963</option>
                                        <option value="+964" data-flag="🇮🇶">🇮🇶 +964</option>
                                        <option value="+98" data-flag="🇮🇷">🇮🇷 +98</option>
                                    </select>
                                </div>

                                <!-- Phone Number Input -->
                                <div class="flex-1 relative">
                                    <input id="phone_login" type="tel"
                                           class="w-full h-full px-4 py-3 rounded-r-xl rtl:rounded-l-xl border-0 focus:outline-none focus:ring-0 transition-all duration-200"
                                           placeholder="501234567">
                                    <div class="absolute inset-y-0 right-0 pr-3 rtl:left-0 rtl:pl-3 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- OR Divider -->
                            <div class="flex items-center my-4">
                                <div class="flex-1 border-t border-gray-300"></div>
                                <span class="px-4 text-sm text-gray-500 bg-white">{{ __('auth.or') }}</span>
                                <div class="flex-1 border-t border-gray-300"></div>
                            </div>

                            <!-- Identity Number Input -->
                            <div class="relative">
                                <input id="identity_login" type="text" name="identity_number"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200"
                                       placeholder="{{ __('auth.enter_identity_number') }}">
                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'left-0 pl-3' : 'right-0 pr-3' }} flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V4a2 2 0 114 0v2m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                                    </svg>
                                </div>
                            </div>

                            <!-- Hidden input for login field -->
                            <input type="hidden" id="login" name="login" value="{{ old('login') }}">
                        </div>
                        @error('login')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ __('auth.password') }}
                        </label>
                        <input id="password" type="password" name="password" required readonly
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-center text-2xl tracking-widest font-mono bg-gray-50 @error('password') border-red-500 ring-2 ring-red-200 @enderror"
                               placeholder="••••••">
                        @error('password')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror

                        <!-- Numeric Keypad - Hidden on mobile -->
                        <div class="mt-6 hidden md:grid grid-cols-3 gap-3">
                            <button type="button" onclick="addDigit('1')" class="bg-gradient-to-br from-gray-50 to-gray-100 hover:from-emerald-50 hover:to-emerald-100 border border-gray-200 hover:border-emerald-300 py-4 rounded-xl text-lg font-semibold transition-all duration-200 hover:shadow-md transform hover:scale-105">1</button>
                            <button type="button" onclick="addDigit('2')" class="bg-gradient-to-br from-gray-50 to-gray-100 hover:from-emerald-50 hover:to-emerald-100 border border-gray-200 hover:border-emerald-300 py-4 rounded-xl text-lg font-semibold transition-all duration-200 hover:shadow-md transform hover:scale-105">2</button>
                            <button type="button" onclick="addDigit('3')" class="bg-gradient-to-br from-gray-50 to-gray-100 hover:from-emerald-50 hover:to-emerald-100 border border-gray-200 hover:border-emerald-300 py-4 rounded-xl text-lg font-semibold transition-all duration-200 hover:shadow-md transform hover:scale-105">3</button>
                            <button type="button" onclick="addDigit('4')" class="bg-gradient-to-br from-gray-50 to-gray-100 hover:from-emerald-50 hover:to-emerald-100 border border-gray-200 hover:border-emerald-300 py-4 rounded-xl text-lg font-semibold transition-all duration-200 hover:shadow-md transform hover:scale-105">4</button>
                            <button type="button" onclick="addDigit('5')" class="bg-gradient-to-br from-gray-50 to-gray-100 hover:from-emerald-50 hover:to-emerald-100 border border-gray-200 hover:border-emerald-300 py-4 rounded-xl text-lg font-semibold transition-all duration-200 hover:shadow-md transform hover:scale-105">5</button>
                            <button type="button" onclick="addDigit('6')" class="bg-gradient-to-br from-gray-50 to-gray-100 hover:from-emerald-50 hover:to-emerald-100 border border-gray-200 hover:border-emerald-300 py-4 rounded-xl text-lg font-semibold transition-all duration-200 hover:shadow-md transform hover:scale-105">6</button>
                            <button type="button" onclick="addDigit('7')" class="bg-gradient-to-br from-gray-50 to-gray-100 hover:from-emerald-50 hover:to-emerald-100 border border-gray-200 hover:border-emerald-300 py-4 rounded-xl text-lg font-semibold transition-all duration-200 hover:shadow-md transform hover:scale-105">7</button>
                            <button type="button" onclick="addDigit('8')" class="bg-gradient-to-br from-gray-50 to-gray-100 hover:from-emerald-50 hover:to-emerald-100 border border-gray-200 hover:border-emerald-300 py-4 rounded-xl text-lg font-semibold transition-all duration-200 hover:shadow-md transform hover:scale-105">8</button>
                            <button type="button" onclick="addDigit('9')" class="bg-gradient-to-br from-gray-50 to-gray-100 hover:from-emerald-50 hover:to-emerald-100 border border-gray-200 hover:border-emerald-300 py-4 rounded-xl text-lg font-semibold transition-all duration-200 hover:shadow-md transform hover:scale-105">9</button>
                            <button type="button" onclick="clearPassword()" class="bg-gradient-to-br from-red-50 to-red-100 hover:from-red-100 hover:to-red-200 border border-red-200 hover:border-red-300 py-4 rounded-xl text-lg font-semibold transition-all duration-200 text-red-600 hover:shadow-md transform hover:scale-105">
                                <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                            <button type="button" onclick="addDigit('0')" class="bg-gradient-to-br from-gray-50 to-gray-100 hover:from-emerald-50 hover:to-emerald-100 border border-gray-200 hover:border-emerald-300 py-4 rounded-xl text-lg font-semibold transition-all duration-200 hover:shadow-md transform hover:scale-105">0</button>
                            <button type="button" onclick="removeDigit()" class="bg-gradient-to-br from-yellow-50 to-yellow-100 hover:from-yellow-100 hover:to-yellow-200 border border-yellow-200 hover:border-yellow-300 py-4 rounded-xl text-lg font-semibold transition-all duration-200 text-yellow-600 hover:shadow-md transform hover:scale-105">
                                <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M3 12l6.414 6.414a2 2 0 001.414.586H19a2 2 0 002-2V7a2 2 0 00-2-2h-8.172a2 2 0 00-1.414.586L3 12z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Forgot Password Link -->
                    <div class="text-center">
                        <button type="button" onclick="showForgotPasswordModal()" class="text-sm text-emerald-600 hover:text-emerald-500 font-semibold transition-colors">
                            {{ __('auth.forgot_password') }}
                        </button>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input type="checkbox" name="remember" id="remember" class="h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-gray-300 rounded">
                        <label for="remember" class="{{ app()->getLocale() == 'ar' ? 'mr-2' : 'ml-2' }} block text-sm text-gray-700">
                            {{ __('auth.remember_me') }}
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-gradient-to-r from-emerald-500 to-green-600 text-white py-3 px-4 rounded-xl hover:from-emerald-600 hover:to-green-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition-all duration-200 font-semibold text-lg shadow-lg hover:shadow-xl transform hover:scale-105">
                        {{ __('auth.sign_in') }}
                    </button>

                    <!-- Links -->
                    <div class="text-center space-y-2">
                        <p class="text-sm text-gray-600">
                            {{ __('auth.dont_have_account') }}
                            <a href="{{ route('register') }}" class="text-emerald-600 hover:text-emerald-500 font-semibold transition-colors">
                                {{ __('auth.sign_up') }}
                            </a>
                        </p>
                    </div>
                </form>

                <!-- Forgot Password Modal -->
                <div id="forgotPasswordModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
                    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 transform transition-all duration-300 scale-95 opacity-0" id="forgotPasswordContent">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-11.83 1M9 7a2 2 0 012-2m0 0a2 2 0 012 2m-6 0a6 6 0 1011.83-1M9 7h6m0 0v4a6.76 6.76 0 01-1.5 4.33m0-4.33A6.76 6.76 0 0116.5 15v-4.33M7.5 15a6.76 6.76 0 001.5-4.33v4.33m0 0A6.76 6.76 0 009 19.5M15 19.5a6.76 6.76 0 01-6 0"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ __('auth.reset_password') }}</h3>
                            <p class="text-gray-600">{{ __('auth.enter_phone_for_reset') }}</p>
                        </div>

                        <form id="forgotPasswordForm" class="space-y-6">
                            @csrf
                            <div>
                                <label for="forgot_phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                    {{ __('auth.phone_number') }}
                                </label>
                                <div class="flex flex-row rtl:flex-row-reverse p-1 rounded-xl border border-gray-300 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-transparent transition-all duration-200">
                                    <!-- Country Selector -->
                                    <div class="relative">
                                        <select id="forgot_country_code"
                                                class="h-full bg-transparent rtl:text-left rounded-l-xl border-r rtl:rounded-r-xl rtl:border-l border-gray-300 bg-gray-50 px-3 py-3 text-gray-700 focus:outline-none focus:ring-0 focus:border-gray-300 min-w-[120px]">
                                            <option value="+966" data-flag="🇸🇦">🇸🇦 +966</option>
                                            <option value="+971" data-flag="🇦🇪">🇦🇪 +971</option>
                                            <option value="+965" data-flag="🇰🇼">🇰🇼 +965</option>
                                            <option value="+973" data-flag="🇧🇭">🇧🇭 +973</option>
                                            <option value="+974" data-flag="🇶🇦">🇶🇦 +974</option>
                                            <option value="+968" data-flag="🇴🇲">🇴🇲 +968</option>
                                            <option value="+1" data-flag="🇺🇸">🇺🇸 +1</option>
                                            <option value="+44" data-flag="🇬🇧">🇬🇧 +44</option>
                                            <option value="+33" data-flag="🇫🇷">🇫🇷 +33</option>
                                            <option value="+49" data-flag="🇩🇪">🇩🇪 +49</option>
                                            <option value="+86" data-flag="🇨🇳">🇨🇳 +86</option>
                                            <option value="+91" data-flag="🇮🇳">🇮🇳 +91</option>
                                            <option value="+81" data-flag="🇯🇵">🇯🇵 +81</option>
                                            <option value="+82" data-flag="🇰🇷">🇰🇷 +82</option>
                                            <option value="+55" data-flag="🇧🇷">🇧🇷 +55</option>
                                            <option value="+52" data-flag="🇲🇽">🇲🇽 +52</option>
                                            <option value="+61" data-flag="🇦🇺">🇦🇺 +61</option>
                                            <option value="+7" data-flag="🇷🇺">🇷🇺 +7</option>
                                            <option value="+90" data-flag="🇹🇷">🇹🇷 +90</option>
                                            <option value="+20" data-flag="🇪🇬">🇪🇬 +20</option>
                                            <option value="+212" data-flag="🇲🇦">🇲🇦 +212</option>
                                            <option value="+213" data-flag="🇩🇿">🇩🇿 +213</option>
                                            <option value="+216" data-flag="🇹🇳">🇹🇳 +216</option>
                                            <option value="+218" data-flag="🇱🇾">🇱🇾 +218</option>
                                            <option value="+249" data-flag="🇸🇩">🇸🇩 +249</option>
                                            <option value="+962" data-flag="🇯🇴">🇯🇴 +962</option>
                                            <option value="+961" data-flag="🇱🇧">🇱🇧 +961</option>
                                            <option value="+963" data-flag="🇸🇾">🇸🇾 +963</option>
                                            <option value="+964" data-flag="🇮🇶">🇮🇶 +964</option>
                                            <option value="+98" data-flag="🇮🇷">🇮🇷 +98</option>
                                        </select>
                                    </div>
                                    <!-- Phone Number Input -->
                                    <div class="flex-1 relative">
                                        <input id="forgot_phone_number" type="tel"
                                               class="w-full h-full px-4 py-3 {{ app()->getLocale() == 'ar' ? 'rounded-l-xl' : 'rounded-r-xl' }} border-0 focus:outline-none focus:ring-0 transition-all duration-200"
                                               placeholder="501234567">
                                        <input type="hidden" id="forgot_phone" name="phone">
                                        <div class="absolute inset-y-0 rtl:left-0 rtl:pl-3 right-0 pr-3 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- OR Divider -->
                                <div class="flex items-center my-4">
                                    <div class="flex-1 border-t border-gray-300"></div>
                                    <span class="px-4 text-sm text-gray-500 bg-white">{{ __('auth.or') }}</span>
                                    <div class="flex-1 border-t border-gray-300"></div>
                                </div>

                                <!-- Identity Number Input -->
                                <div class="relative">
                                    <input id="identity_login" type="text"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200"
                                           placeholder="{{ __('auth.enter_identity_number') }}">
                                    <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'left-0 pl-3' : 'right-0 pr-3' }} flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V4a2 2 0 114 0v2m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div id="forgot_phone_error" class="mt-2 text-sm text-red-600 hidden flex items-center">
                                <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                <span id="forgot_phone_error_text"></span>
                            </div>

                            <div class="flex space-x-4 {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                                <button type="button" onclick="hideForgotPasswordModal()" class="flex-1 bg-gray-100 text-gray-700 py-3 px-4 rounded-xl hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 transition-all duration-200 font-semibold">
                                    {{ __('common.cancel') }}
                                </button>
                                <button type="submit" class="flex-1 bg-gradient-to-r from-blue-500 to-indigo-600 text-white py-3 px-4 rounded-xl hover:from-blue-600 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl transform hover:scale-105">
                                    {{ __('auth.send_otp') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- OTP Verification Modal -->
                <div id="otpVerificationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
                    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 transform transition-all duration-300 scale-95 opacity-0" id="otpVerificationContent">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ __('auth.verify_otp') }}</h3>
                            <p class="text-gray-600">{{ __('auth.otp_sent_to') }} <span id="otpPhoneDisplay" class="font-semibold text-emerald-600"></span></p>
                        </div>

                        <form id="otpVerificationForm" class="space-y-6">
                            @csrf
                            <input type="hidden" id="reset_phone" name="phone">

                            <div>
                                <label for="reset_otp" class="block text-sm font-semibold text-gray-700 mb-2">
                                    {{ __('auth.verification_code') }}
                                </label>
                                <input id="reset_otp" type="text" name="otp" required maxlength="6" pattern="\d{6}"
                                       class="w-full px-4 py-4 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-center text-3xl tracking-widest font-mono bg-gray-50"
                                       placeholder="000000">
                                <div id="reset_otp_error" class="mt-2 text-sm text-red-600 hidden flex items-center">
                                    <svg class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span id="reset_otp_error_text"></span>
                                </div>
                            </div>

                            <div>
                                <label for="new_password" class="block text-sm font-semibold text-gray-700 mb-2">
                                    {{ __('auth.new_password') }}
                                </label>
                                <input id="new_password" type="password" name="new_password" required maxlength="6" pattern="\d{6}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-center text-2xl tracking-widest font-mono"
                                       placeholder="••••••">
                            </div>

                            <div>
                                <label for="new_password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                                    {{ __('auth.confirm_new_password') }}
                                </label>
                                <input id="new_password_confirmation" type="password" name="new_password_confirmation" required maxlength="6" pattern="\d{6}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-center text-2xl tracking-widest font-mono"
                                       placeholder="••••••">
                            </div>

                            <div class="flex space-x-4 {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                                <button type="button" onclick="hideOtpVerificationModal()" class="flex-1 bg-gray-100 text-gray-700 py-3 px-4 rounded-xl hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 transition-all duration-200 font-semibold">
                                    {{ __('common.cancel') }}
                                </button>
                                <button type="submit" class="flex-1 bg-gradient-to-r from-emerald-500 to-green-600 text-white py-3 px-4 rounded-xl hover:from-emerald-600 hover:to-green-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl transform hover:scale-105">
                                    {{ __('auth.reset_password') }}
                                </button>
                            </div>

                            <div class="text-center">
                                <button type="button" onclick="resendResetOtp()" class="text-sm text-gray-600 hover:text-gray-800 underline transition-colors">
                                    {{ __('auth.resend_code') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                @if(session('status'))
                    <div class="mt-6 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl" role="alert">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            {{ session('status') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        let password = '';

        function addDigit(digit) {
            if (password.length < 6) {
                password += digit;
                updatePasswordDisplay();
            }
        }

        function removeDigit() {
            if (password.length > 0) {
                password = password.slice(0, -1);
                updatePasswordDisplay();
            }
        }

        function clearPassword() {
            password = '';
            updatePasswordDisplay();
        }

        function updatePasswordDisplay() {
            const passwordField = document.getElementById('password');
            passwordField.value = password;

            // Update placeholder to show dots
            const dots = '•'.repeat(password.length);
            const remaining = '•'.repeat(6 - password.length);
            passwordField.placeholder = dots + remaining;

            // Auto-submit when 6 digits are entered
            if (password.length === 6) {
                setTimeout(() => {
                    document.getElementById('loginForm').submit();
                }, 300);
            }
        }

        // Prevent manual typing in password field on desktop only
        if (window.innerWidth >= 768) { // md breakpoint
            document.getElementById('password').addEventListener('keydown', function(e) {
                e.preventDefault();
            });
        } else {
            // On mobile, allow numeric input only
            document.getElementById('password').addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
                if (this.value.length > 6) {
                    this.value = this.value.slice(0, 6);
                }
            });

            // Make password field editable on mobile
            document.getElementById('password').removeAttribute('readonly');
            document.getElementById('password').placeholder = '123456';
        }

        // Forgot Password Modal Functions
        function showForgotPasswordModal() {
            const modal = document.getElementById('forgotPasswordModal');
            const content = document.getElementById('forgotPasswordContent');
            modal.classList.remove('hidden');
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function hideForgotPasswordModal() {
            const modal = document.getElementById('forgotPasswordModal');
            const content = document.getElementById('forgotPasswordContent');
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        function showOtpVerificationModal(phone) {
            hideForgotPasswordModal();
            const modal = document.getElementById('otpVerificationModal');
            const content = document.getElementById('otpVerificationContent');
            document.getElementById('otpPhoneDisplay').textContent = phone;
            document.getElementById('reset_phone').value = phone;
            modal.classList.remove('hidden');
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
                document.getElementById('reset_otp').focus();
            }, 10);
        }

        function hideOtpVerificationModal() {
            const modal = document.getElementById('otpVerificationModal');
            const content = document.getElementById('otpVerificationContent');
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Handle forgot password form submission
        document.getElementById('forgotPasswordForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const phone = document.getElementById('forgot_phone').value;
            const errorDiv = document.getElementById('forgot_phone_error');
            const errorText = document.getElementById('forgot_phone_error_text');

            if (!phone) {
                errorDiv.classList.remove('hidden');
                errorText.textContent = '{{ __("auth.phone_required") }}';
                return;
            }

            // Send AJAX request to send OTP
            fetch('{{ route("password.send-otp") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ phone: phone })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showOtpVerificationModal(phone);
                    } else {
                        errorDiv.classList.remove('hidden');
                        errorText.textContent = data.message || '{{ __("auth.error_sending_otp") }}';
                    }
                })
                .catch(error => {
                    errorDiv.classList.remove('hidden');
                    errorText.textContent = '{{ __("auth.error_sending_otp") }}';
                });
        });

        // Handle OTP verification form submission
        document.getElementById('otpVerificationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const errorDiv = document.getElementById('reset_otp_error');
            const errorText = document.getElementById('reset_otp_error_text');

            // Validate passwords match
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('new_password_confirmation').value;

            if (newPassword !== confirmPassword) {
                errorDiv.classList.remove('hidden');
                errorText.textContent = '{{ __("auth.passwords_do_not_match") }}';
                return;
            }

            // Send AJAX request to verify OTP and reset password
            fetch('{{ route("password.reset-with-otp") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        hideOtpVerificationModal();
                        // Show success message
                        alert('{{ __("auth.password_reset_success") }}');
                        // Optionally redirect or auto-fill login
                    } else {
                        errorDiv.classList.remove('hidden');
                        errorText.textContent = data.message || '{{ __("auth.invalid_otp") }}';
                    }
                })
                .catch(error => {
                    errorDiv.classList.remove('hidden');
                    errorText.textContent = '{{ __("auth.error_resetting_password") }}';
                });
        });

        function resendResetOtp() {
            const phone = document.getElementById('reset_phone').value;

            fetch('{{ route("password.send-otp") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ phone: phone })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('{{ __("auth.otp_resent") }}');
                    } else {
                        alert('{{ __("auth.error_sending_otp") }}');
                    }
                });
        }

        // Restrict OTP and password inputs to numbers only
        document.getElementById('reset_otp').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        document.getElementById('new_password').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        document.getElementById('new_password_confirmation').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Phone number handling for login
        const countryCodeLoginSelect = document.getElementById('country_code_login');
        const phoneLoginInput = document.getElementById('phone_login');
        const identityLoginInput = document.getElementById('identity_login');
        const loginInput = document.getElementById('login');

        function updateLoginPhonePlaceholder() {
            const countryCode = countryCodeLoginSelect.value;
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
            phoneLoginInput.placeholder = placeholders[countryCode] || '1234567890';
        }

        function updateLoginField() {
            const phoneNumber = phoneLoginInput.value.replace(/[^0-9]/g, '');
            const identityNumber = identityLoginInput.value.replace(/[^0-9]/g, '');

            if (phoneNumber) {
                const countryCode = countryCodeLoginSelect.value;
                loginInput.value = countryCode + phoneNumber;
                identityLoginInput.value = ''; // Clear identity when phone is used
            } else if (identityNumber) {
                loginInput.value = identityNumber;
            } else {
                loginInput.value = '';
            }
        }

        countryCodeLoginSelect.addEventListener('change', function() {
            updateLoginPhonePlaceholder();
            updateLoginField();
        });

        phoneLoginInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            updateLoginField();
        });

        identityLoginInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            updateLoginField();
            if (this.value) {
                phoneLoginInput.value = ''; // Clear phone when identity is used
            }
        });

        // Phone number handling for forgot password
        const forgotCountryCodeSelect = document.getElementById('forgot_country_code');
        const forgotPhoneNumberInput = document.getElementById('forgot_phone_number');
        const forgotPhoneInput = document.getElementById('forgot_phone');

        function updateForgotPhonePlaceholder() {
            const countryCode = forgotCountryCodeSelect.value;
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
            forgotPhoneNumberInput.placeholder = placeholders[countryCode] || '1234567890';
        }

        function updateForgotFullPhone() {
            const countryCode = forgotCountryCodeSelect.value;
            const phoneNumber = forgotPhoneNumberInput.value.replace(/[^0-9]/g, '');
            forgotPhoneInput.value = phoneNumber ? countryCode + phoneNumber : '';
        }

        forgotCountryCodeSelect.addEventListener('change', function() {
            updateForgotPhonePlaceholder();
            updateForgotFullPhone();
        });

        forgotPhoneNumberInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            updateForgotFullPhone();
        });

        // Initialize
        updateLoginPhonePlaceholder();
        updateForgotPhonePlaceholder();
        updateLoginField();
        updateForgotFullPhone();

        // Close modals when clicking outside
        document.getElementById('forgotPasswordModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideForgotPasswordModal();
            }
        });

        document.getElementById('otpVerificationModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideOtpVerificationModal();
            }
        });
    </script>
@endsection
