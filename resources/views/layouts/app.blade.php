<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-authenticated" content="{{ auth()->check() ? 'true' : 'false' }}">

    @php
        $pageMeta = isset($pageMetadata) ? $pageMetadata : [
            'title' => __('welcome.title'),
            'description' => __('welcome.meta_description'),
            'keywords' => __('welcome.meta_keywords'),
            'image' => '/public/bayan.png'
        ];
        $siteUrl = config('app.url');
        $currentUrl = url()->current();
    @endphp

    <title>{{ $pageMeta['title'] }}</title>
    <meta name="description" content="{{ $pageMeta['description'] }}">
    <meta name="keywords" content="{{ $pageMeta['keywords'] }}">
    <meta name="theme-color" content="#10b981">
    <meta name="robots" content="index, follow">
    <meta name="language" content="{{ app()->getLocale() }}">

    <link rel="canonical" href="{{ $currentUrl }}">
    @if(app()->getLocale() === 'ar')
        <link rel="alternate" hreflang="en" href="{{ str_replace('/ar/', '/en/', $currentUrl) }}">
        <link rel="alternate" hreflang="ur" href="{{ str_replace('/ar/', '/ur/', $currentUrl) }}">
    @elseif(app()->getLocale() === 'en')
        <link rel="alternate" hreflang="ar" href="{{ str_replace('/en/', '/ar/', $currentUrl) }}">
        <link rel="alternate" hreflang="ur" href="{{ str_replace('/en/', '/ur/', $currentUrl) }}">
    @elseif(app()->getLocale() === 'ur')
        <link rel="alternate" hreflang="ar" href="{{ str_replace('/ur/', '/ar/', $currentUrl) }}">
        <link rel="alternate" hreflang="en" href="{{ str_replace('/ur/', '/en/', $currentUrl) }}">
    @endif

    <meta property="og:title" content="{{ $pageMeta['title'] }}">
    <meta property="og:description" content="{{ $pageMeta['description'] }}">
    <meta property="og:image" content="{{ $siteUrl . $pageMeta['image'] }}">
    <meta property="og:url" content="{{ $currentUrl }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageMeta['title'] }}">
    <meta name="twitter:description" content="{{ $pageMeta['description'] }}">
    <meta name="twitter:image" content="{{ $siteUrl . $pageMeta['image'] }}">

    @if(env('GOOGLE_SEARCH_CONSOLE_META_TAG'))
        <meta name="google-site-verification" content="{{ env('GOOGLE_SEARCH_CONSOLE_META_TAG') }}" />
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="dns-prefetch" href="https://fonts.bunny.net">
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

    <style>
        * {
            font-family: {{ app()->getLocale() == 'ar' ? "'Tajawal', sans-serif" : "'Raleway', sans-serif" }};
        }
        .gradient-text {
            background: linear-gradient(135deg, #065f46, #10b981);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .language-switcher {
            position: relative;
            display: inline-block;
        }

        .language-toggle {
            background: linear-gradient(135deg, #07694c 0%, #18bf87 100%);
            border: none;
            border-radius: 25px;
            padding: 8px 16px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .language-toggle:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .language-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            min-width: 120px;
            z-index: 1000;
        }

        .language-switcher:hover .language-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .language-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            text-decoration: none;
            color: #374151;
            transition: background-color 0.2s ease;
            border-radius: 8px;
            margin: 4px;
        }

        .language-option:hover {
            background-color: #f3f4f6;
            color: #1f2937;
        }

        .language-option.active {
            background-color: #e5e7eb;
            font-weight: 600;
        }

        .flag-icon {
            width: 20px;
            height: 15px;
            border-radius: 2px;
            display: inline-block;
        }

        .flag-en {
            background: linear-gradient(to bottom, #012169 33%, white 33%, white 66%, #C8102E 66%);
        }

        .flag-ar {
            background: linear-gradient(to bottom, #000 33%, white 33%, white 66%, #D80027 66%);
        }
    </style>
</head>
<body class="antialiased bg-gray-50">
<div class="min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center space-x-4 {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 rounded-md flex items-center justify-center shadow p-[1px]">
                            <a href="{{ auth()->check() ? route('dashboard') : route('welcome') }}"><img class="rounded-md cursor-pointer" src="{{ Storage::url('logo.png') }}" alt="{{ __('seo.alt_logo') }}" title="{{ config('app.name') }} - {{ __('welcome.system_name') }}"></a>
                        </div>
                    </div>
                    <div class="text-xl font-bold gradient-text mt-1">
                        <a href="{{ auth()->check() ? route('dashboard') : route('welcome') }}">{{ config('app.name') }}</a>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button type="button" id="mobile-menu-button" class="text-gray-600 hover:text-gray-900 focus:outline-none focus:text-gray-900 p-2">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>

                <!-- Desktop Navigation -->
                @auth
                    <div class="hidden md:flex items-center space-x-4 rtl:space-x-reverse">
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">
                            {{ __('navbar.dashboard') }}
                        </a>
                        <a href="{{ route('subscriptions.my-subscription') }}" class="text-gray-600 hover:text-gray-900">
                            {{ __('navbar.subscriptions') }}
                        </a>
                        <a href="{{ route('profile.show') }}" class="text-gray-600 hover:text-gray-900">
                            {{ __('navbar.profile') }}
                        </a>
                        <a href="{{ route('drivers.index') }}" class="text-gray-600 hover:text-gray-900">
                            {{ __('navbar.drivers') }}
                        </a>
                        <a href="{{ route('vehicles.index') }}" class="text-gray-600 hover:text-gray-900">
                            {{ __('navbar.vehicles') }}
                        </a>
                        <a href="{{ route('trips.index') }}" class="text-gray-600 hover:text-gray-900">
                            {{ __('transport.transport_documents') }}
                        </a>
                        <x-language-switcher></x-language-switcher>
                        <div class="ltr:border-l border-gray-300 rtl:border-r rtl:pr-2 ltr:pl-2">
                            <form method="POST" action="{{ route('logout') }}" class="inline m-0">
                                @csrf
                                <button type="submit" class="text-gray-600 hover:text-gray-900 font-medium">
                                    {{ __('navbar.logout') }}
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="hidden md:flex items-center space-x-4 rtl:space-x-reverse">
                        <x-language-switcher></x-language-switcher>
                        <a href="/login" class="text-gray-700 hover:text-emerald-600 transition-colors font-medium">{{ __('welcome.nav_login') }}</a>
                        <a href="/register" class="bg-gradient-to-r from-emerald-500 to-green-600 text-white px-6 py-2 rounded-lg hover:shadow-lg transition-all duration-300 font-medium">
                            {{ __('welcome.nav_register') }}
                        </a>
                    </div>
                @endauth
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div id="mobile-menu" class="md:hidden hidden bg-white border-t border-gray-200 shadow-lg">
            <div class="px-4 py-4 space-y-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="block text-gray-600 hover:text-emerald-600 transition-colors font-medium py-2">
                        {{ __('navbar.dashboard') }}
                    </a>
                    <a href="{{ route('subscriptions.my-subscription') }}" class="block text-gray-600 hover:text-emerald-600 transition-colors font-medium py-2">
                        {{ __('navbar.subscriptions') }}
                    </a>
                    <a href="{{ route('profile.show') }}" class="block text-gray-600 hover:text-emerald-600 transition-colors font-medium py-2">
                        {{ __('navbar.profile') }}
                    </a>
                    <a href="{{ route('drivers.index') }}" class="block text-gray-600 hover:text-emerald-600 transition-colors font-medium py-2">
                        {{ __('navbar.drivers') }}
                    </a>
                    <a href="{{ route('vehicles.index') }}" class="block text-gray-600 hover:text-emerald-600 transition-colors font-medium py-2">
                        {{ __('navbar.vehicles') }}
                    </a>
                    <a href="{{ route('trips.index') }}" class="block text-gray-600 hover:text-emerald-600 transition-colors font-medium py-2">
                        {{ __('transport.transport_documents') }}
                    </a>
                    <x-language-switcher></x-language-switcher>
                    <!-- Language Switcher for Mobile -->
                    <!-- Logout Button for Mobile -->
                    <div class="border-t border-gray-200 pt-3 mt-3">
                        <form method="POST" action="{{ route('logout') }}" class="inline m-0">
                            @csrf
                            <button type="submit" class="w-full text-left text-red-600 hover:text-red-700 font-medium py-2">
                                {{ __('navbar.logout') }}
                            </button>
                        </form>
                    </div>
                @else
                    <x-language-switcher></x-language-switcher>
                    <!-- Language Switcher for Mobile -->
                    <!-- Auth Links for Mobile -->
                    <div class="border-t border-gray-200 pt-3 mt-3 space-y-3">
                        <a href="/login" class="block text-green-600 hover:text-green-700 border-2 border-green-600 px-6 py-3 rounded-lg transition-colors font-medium text-center">
                            {{ __('welcome.nav_login') }}
                        </a>
                        <a href="/register" class="block bg-gradient-to-r from-emerald-500 to-green-600 text-white px-6 py-3 rounded-lg hover:shadow-lg transition-all duration-300 font-medium text-center">
                            {{ __('welcome.nav_register') }}
                        </a>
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
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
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
    // Mobile menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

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
