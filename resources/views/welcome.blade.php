@extends('layouts.app')

@section('content')
    @php
        $pageMetadata = [
            'title' => __('welcome.title'),
            'description' => __('welcome.meta_description'),
            'keywords' => __('welcome.meta_keywords'),
            'image' => '/public/bayan.png'
        ];
    @endphp

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "{{ config('app.name') }}",
        "description": "{{ __('welcome.meta_description') }}",
        "url": "{{ config('app.url') }}",
        "logo": "{{ config('app.url') }}/public/logo.png",
        "sameAs": [
            "https://www.facebook.com/transportsa",
            "https://www.twitter.com/transportsa",
            "https://www.instagram.com/transportsa"
        ],
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "SA",
            "addressLocality": "{{ __('seo.region_riyadh') }}"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "contactType": "Customer Support",
            "availableLanguage": ["en", "ar", "ur"]
        }
    }
    </script>

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BreadcrumbList",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "{{ __('welcome.nav_home') }}",
                "item": "{{ route('welcome') }}"
            },
            {
                "@type": "ListItem",
                "position": 2,
                "name": "{{ __('welcome.nav_services') }}",
                "item": "{{ route('welcome') }}#services"
            },
            {
                "@type": "ListItem",
                "position": 3,
                "name": "{{ __('welcome.pricing_title') }}",
                "item": "{{ route('subscriptions.index') }}"
            }
        ]
    }
    </script>

    <!-- Main Hero Section -->
    <div class="max-w-7xl mx-auto w-full">
        <div class="flex flex-col md:content-grid md:grid md:grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center overflow-hidden px-8 md:mt-8">
            <!-- Content Side -->
            <div class="text-center lg:text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} fade-in pt-5 md:pt-0">

                <h1 class="hero-title text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-bold mb-6 leading-tight text-green-primary">
                    {{ is_array($settings['hero']['hero_title_1']) ? ($settings['hero']['hero_title_1'][0] ?? 'Default Title') : $settings['hero']['hero_title_1'] }}
                    <span class="block text-green-secondary mt-2">
                        {{ is_array($settings['hero']['hero_title_2']) ? ($settings['hero']['hero_title_2'][0] ?? __('welcome.hero_title_2')) : ($settings['hero']['hero_title_2'] ?? __('welcome.hero_title_2')) }}
                    </span>
                </h1>

                <p class="hero-subtitle text-lg sm:text-xl lg:text-2xl mb-8 text-gray-600 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    {{ is_array($settings['hero']['hero_subtitle']) ? ($settings['hero']['hero_subtitle'][0] ?? __('welcome.meta_description')) : ($settings['hero']['hero_subtitle'] ?? __('welcome.meta_description')) }}
                </p>

                <!-- Action Buttons - Desktop View -->
                <div class="btn-container hidden md:flex flex-col gap-4 justify-center lg:justify-{{ app()->getLocale() == 'ar' ? 'end' : 'start' }} items-center mb-12">
                    <button onclick="openContactModal()" class="btn-hover bg-green-primary text-white px-6 sm:px-8 py-3 sm:py-4 rounded-xl font-semibold text-base sm:text-lg shadow-lg w-full">
                        {{ __('common.contact_us') }}
                    </button>

                    <a href="{{ route('subscriptions.index') }}" class="btn-hover bg-white text-green-primary px-6 sm:px-8 py-3 sm:py-4 rounded-xl font-semibold text-base sm:text-lg shadow-lg border-2 border-green-primary hover:bg-green-primary hover:text-white w-full text-center">
                        {{ __('welcome.pricing_title') }}
                    </a>

                    <button onclick="openPrivacyModal()" class="btn-hover bg-transparent text-green-primary px-6 sm:px-8 py-3 sm:py-4 rounded-xl font-semibold text-base sm:text-lg border-2 border-green-primary hover:bg-green-primary hover:text-white w-full">
                        {{ __('common.privacy_policy') }}
                    </button>
                </div>

                <!-- Action Buttons - Mobile View -->
                <div class="btn-container md:hidden flex flex-col gap-4 justify-center items-center mb-12">
                    <div class="flex flex-col sm:flex-row gap-4 w-full">
                        <a href="{{ route('login') }}" class="btn-hover bg-green-primary text-white px-6 py-3 rounded-xl font-semibold text-base shadow-lg flex-1 text-center hover:bg-green-600 transition duration-200">
                            {{ __('welcome.nav_login') }}
                        </a>
                        <a href="{{ route('register') }}" class="btn-hover bg-white text-green-primary px-6 py-3 rounded-xl font-semibold text-base shadow-lg border-2 border-green-primary flex-1 text-center hover:bg-green-primary hover:text-white transition duration-200">
                            {{ __('welcome.nav_register') }}
                        </a>
                    </div>
                </div>

            </div>

            <!-- Truck Image Side (Hidden on Mobile) -->
            <div class="truck-container fade-in hidden lg:flex justify-center lg:justify-{{ app()->getLocale() == 'ar' ? 'start' : 'end' }}">
                <div class="relative">
                    <img src="{{ Storage::url('bayan.png') }}"
                         alt="{{ __('seo.alt_truck_image') }}"
                         title="{{ __('welcome.system_name') }} - {{ __('welcome.nav_home') }}"
                         class="truck-image rounded-2xl max-w-sm sm:max-w-md lg:max-w-lg"
                         loading="lazy">
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Modal -->
    <div id="contactModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold">{{ __('common.contact_us') }}</h3>
                    <button onclick="closeContactModal()" class="text-white hover:text-gray-200 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <div id="contactContent" class="space-y-4">
                    @if(!empty($settings['contact']['contact_email']))
                        <div class="flex items-center space-x-3 {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                            <svg class="w-5 h-5 text-green-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <div>
                                <p class="font-medium text-gray-900">Email</p>
                                <p class="text-gray-600">{{ $settings['contact']['contact_email'] ?? 'Not configured' }}</p>
                            </div>
                        </div>
                    @endif

                    @if(!empty($settings['contact']['contact_phone']))
                        <div class="flex items-center space-x-3 {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                            <svg class="w-5 h-5 text-green-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <div>
                                <p class="font-medium text-gray-900">Phone</p>
                                <p class="text-gray-600">{{ $settings['contact']['contact_phone'] ?? 'Not configured' }}</p>
                            </div>
                        </div>
                    @endif

                    @if(!empty($settings['contact']['contact_address']))
                        <div class="flex items-center space-x-3 {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                            <svg class="w-5 h-5 text-green-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <div>
                                <p class="font-medium text-gray-900">Address</p>
                                <p class="text-gray-600">{{ $settings['contact']['contact_address'] ?? 'Not configured' }}</p>
                            </div>
                        </div>
                    @endif

                    @if(!empty($settings['contact']['working_hours']))
                        <div class="flex items-center space-x-3 {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                            <svg class="w-5 h-5 text-green-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="font-medium text-gray-900">Working Hours</p>
                                <p class="text-gray-600">
                                    {{ is_array($settings['contact']['working_hours'] ?? null)
                                        ? implode(', ', $settings['contact']['working_hours'])
                                        : ($settings['contact']['working_hours'] ?? 'Not configured') }}
                                </p>
                            </div>
                        </div>
                    @endif

                    @if(!empty($settings['contact']['whatsapp_number']))
                        <div class="flex items-center space-x-3 {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                            <svg class="w-5 h-5 text-green-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8h18M3 8a1 1 0 00-1 1v10a1 1 0 001 1h18a1 1 0 001-1V9a1 1 0 00-1-1zm0 0V7a2 2 0 012-2h14a2 2 0 012 2v1"/>
                            </svg>
                            <div>
                                <p class="font-medium text-gray-900">WhatsApp</p>
                                <p class="text-gray-600">{{ $settings['contact']['whatsapp_number'] ?? 'Not configured' }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Privacy Modal -->
    <div id="privacyModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold">{{ __('common.privacy_policy') }}</h3>
                    <button onclick="closePrivacyModal()" class="text-white hover:text-gray-200 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <div id="privacyContent" class="space-y-4 max-h-96 overflow-y-auto">
                </div>
            </div>
        </div>
    </div>

    <style>
        .text-green-primary {
            color: #059669;
        }

        .text-green-secondary {
            color: #10b981;
        }

        .bg-green-primary {
            background-color: #059669;
        }

        .border-green-primary {
            border-color: #059669;
        }

        .hover\:bg-green-primary:hover {
            background-color: #047857;
        }
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease-out;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .truck-image {
            max-width: 100%;
            height: auto;
            /*filter: drop-shadow(0 10px 25px rgba(5, 150, 105, 0.2));*/
        }

        /* Simple Modal Styles */
        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .modal.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            max-width: 90vw;
            max-height: 90vh;
            overflow-y: auto;
            transform: scale(0.95);
            transition: transform 0.2s ease;
            width: 100%;
            max-width: 500px;
        }

        .modal.active .modal-content {
            transform: scale(1);
        }

        .modal-header {
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
            padding: 1.5rem;
            border-radius: 12px 12px 0 0;
        }

        .modal-body {
            padding: 1.5rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem !important;
            }

            .hero-subtitle {
                font-size: 1.125rem !important;
            }

            .btn-container {
                flex-direction: column !important;
                gap: 1rem !important;
            }

            .btn-container button,
            .btn-container a {
                width: 100% !important;
                text-align: center !important;
            }

            .stats-grid {
                grid-template-columns: repeat(1, 1fr) !important;
                gap: 1rem !important;
            }

            .content-grid {
                grid-template-columns: 1fr !important;
                gap: 2rem !important;
            }

            .truck-container {
                order: -1;
                margin-bottom: 2rem;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 1.75rem !important;
            }

            .hero-subtitle {
                font-size: 1rem !important;
            }

            .modal-content {
                margin: 1rem;
                max-width: calc(100vw - 2rem);
            }

            .modal-header,
            .modal-body {
                padding: 1rem;
            }
        }

        .btn-hover {
            transition: all 0.3s ease;
        }

        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(5, 150, 105, 0.3);
        }
    </style>

    <script>
        // Modal Functions
        function openContactModal() {
            const modal = document.getElementById('contactModal');
            modal.classList.add('active');
        }

        function closeContactModal() {
            const modal = document.getElementById('contactModal');
            modal.classList.remove('active');
        }

        function openPrivacyModal() {
            const modal = document.getElementById('privacyModal');
            const privacyContent = document.getElementById('privacyContent');

            privacyContent.innerHTML = '<div class="text-center py-6"><p class="text-gray-600">Loading...</p></div>';

            fetch('{{ route("welcome.get-terms-policy") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.termsPolicy) {
                        privacyContent.innerHTML = `
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Terms & Policy</h4>
                            <div class="text-gray-600 leading-relaxed text-sm">
                                ${data.termsPolicy.content.replace(/\n/g, '<br>')}
                            </div>
                        </div>
                        <div class="text-sm text-gray-500 border-t pt-4 mt-4">
                            <p><strong>Version:</strong> ${data.termsPolicy.version}</p>
                            <p><strong>Effective Date:</strong> ${new Date(data.termsPolicy.effective_date).toLocaleDateString()}</p>
                        </div>
                    `;
                    } else {
                        privacyContent.innerHTML = '<p class="text-gray-600">Terms and policy not found</p>';
                    }
                })
                .catch(error => {
                    console.error('Error loading terms and policy:', error);
                    privacyContent.innerHTML = '<p class="text-red-600">Error loading content</p>';
                });

            modal.classList.add('active');
        }

        function closePrivacyModal() {
            const modal = document.getElementById('privacyModal');
            modal.classList.remove('active');
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal')) {
                e.target.classList.remove('active');
            }
        });

        // Close modals with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal.active').forEach(modal => {
                    modal.classList.remove('active');
                });
            }
        });

        // Initialize animations
        document.addEventListener('DOMContentLoaded', function() {
            const animatedElements = document.querySelectorAll('.fade-in');

            // Simple intersection observer for fade-in animations
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            animatedElements.forEach(el => observer.observe(el));

            // Trigger initial animations
            setTimeout(() => {
                animatedElements.forEach(el => el.classList.add('visible'));
            }, 300);
        });
    </script>
@endsection
