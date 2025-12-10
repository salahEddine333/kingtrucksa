<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin - {{ config('app.name', 'Laravel') }}</title>

    @if(env('GOOGLE_SEARCH_CONSOLE_META_TAG'))
        <meta name="google-site-verification" content="{{ env('GOOGLE_SEARCH_CONSOLE_META_TAG') }}" />
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=raleway:400,500,600,700&display=swap" rel="stylesheet" />
    <link href="https://fonts.bunny.net/css?family=tajawal:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @if(app()->isProduction())
        <link rel="stylesheet" href="{{ asset('build/assets/app-KFUOrQ6_.css') }}">
        <script type="module" src="{{ asset('build/assets/app-CpbF2avD.js') }}"></script>
    @else
        <!-- Development environment - keep Vite for hot reloading -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="antialiased bg-gray-50">
<div class="min-h-screen">
    <!-- Navigation -->
    <nav class="bg-gray-800 shadow-sm">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-white">
                        {{ __('navbar.admin_panel') }}
                    </a>
                </div>

                @auth('admin')
                    <div class="flex items-center space-x-4 rtl:space-x-reverse">
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-300 hover:text-white text-sm">
                            {{ __('navbar.dashboard') }}
                        </a>
                        <a href="{{ route('admin.good-types.index') }}" class="text-gray-300 hover:text-white text-sm">
                            {{ __('good_types.good_types') }}
                        </a>
                        <a href="{{ route('admin.vehicle-locomotive-types.index') }}" class="text-gray-300 hover:text-white text-sm">
                            {{ __('vehicle.locomotive_types') }}
                        </a>
                        <a href="{{ route('admin.vehicles.index') }}" class="text-gray-300 hover:text-white text-sm">
                            {{ __('navbar.vehicles') }}
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="text-gray-300 hover:text-white text-sm">
                            {{ __('navbar.users') }}
                        </a>
                        <a href="{{ route('admin.drivers.index') }}" class="text-gray-300 hover:text-white text-sm">
                            {{ __('navbar.drivers') }}
                        </a>
                        <a href="{{ route('admin.trips.index') }}" class="text-gray-300 hover:text-white text-sm">
                            {{ __('navbar.trips') }}
                        </a>
                        <a href="{{ route('admin.plans.index') }}" class="text-gray-300 hover:text-white text-sm">
                            {{ __('navbar.plans') }}
                        </a>
                        <a href="{{ route('admin.payment-methods.index') }}" class="text-gray-300 hover:text-white text-sm">
                            {{ __('navbar.payment_methods') }}
                        </a>
                        <a href="{{ route('admin.transactions.index') }}" class="text-gray-300 hover:text-white text-sm">
                            {{ __('navbar.transactions') }}
                        </a>
                        <a href="{{ route('admin.terms-policies.index') }}" class="text-gray-300 hover:text-white text-sm">
                            {{ __('navbar.terms_policies') }}
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="text-gray-300 hover:text-white text-sm">
                            {{ __('navbar.reports') }}
                        </a>
                        <a href="{{ route('admin.settings.index') }}" class="text-gray-300 hover:text-white text-sm">
                            {{ __('navbar.settings') }}
                        </a>
{{--                        <a href="{{ route('admin.chat.index') }}" class="text-gray-300 hover:text-white text-sm">--}}
{{--                            Chat--}}
{{--                        </a>--}}

                        <div class="relative inline-block text-left">
                            <x-language-switcher></x-language-switcher>
                        </div>

                        <form method="POST" action="{{ route('admin.logout') }}" class="inline m-0">
                            @csrf
                            <button type="submit" class="text-gray-300 hover:text-white text-sm">
                                {{ __('navbar.logout') }}
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="pb-8">
        @if (session('success'))
            <div class="px-4 sm:px-6 lg:px-8 my-6">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <!-- Display any form errors -->
        @if ($errors->any() || session()->has('error'))
            <div class="px-4 sm:px-6 lg:px-8 my-6">
                <div class="mb-8 bg-red-50 dark:bg-red-900/30 border-l-4 border-red-500 p-6 rounded-xl shadow-sm">
                    <div class="flex items-center mb-3">
                        <svg class="h-6 w-6 text-red-500 mr-3 rtl:ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="text-red-800 dark:text-red-200 font-semibold text-lg">{{ __('common.validation_error_message') }}</h3>
                    </div>
                    <ul class="list-disc list-inside text-sm text-red-700 dark:text-red-300 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                        @if(session()->has('error'))
                            <li>{{ session()->get('error') }}</li>
                        @endif
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>
</div>
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        darkMode: 'class', // Force dark mode to use class strategy
        corePlugins: {
            // Disable preflight to avoid conflicts with existing styles
            preflight: false,
        }
    }
</script>

<script>
    // Mobile menu toggle for admin
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuButton = document.getElementById('admin-mobile-menu-button');
        const mobileMenu = document.getElementById('admin-mobile-menu');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');

                // Toggle hamburger/close icon
                const icon = mobileMenuButton.querySelector('svg');
                if (mobileMenu.classList.contains('hidden')) {
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />';
                } else {
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />';
                }
            });
        }
    });
</script>
</body>
</html>
