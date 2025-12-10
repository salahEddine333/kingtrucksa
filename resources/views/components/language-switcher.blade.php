@php
    $class = request()->routeIs('admin.*') ? 'border-gray-400 bg-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50'
@endphp
<div class="relative inline-block text-left w-full md:w-auto">
    <div class="group">
        <button type="button"
                class="{{ $class }} inline-flex items-center justify-center w-full rounded-md border shadow-sm px-4 py-2 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200"
                id="language-menu-button"
                aria-expanded="false"
                aria-haspopup="true">
            <div class="flex items-center space-x-2 rtl:space-x-reverse">
                @if(app()->getLocale() === 'ar')
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="2" y="4" width="20" height="16" rx="2" fill="#006C35"/>
                        <rect x="2" y="4" width="20" height="5.33" fill="#006C35"/>
                        <rect x="2" y="14.67" width="20" height="5.33" fill="#006C35"/>
                        <rect x="2" y="9.33" width="20" height="5.34" fill="white"/>
                        <circle cx="8" cy="12" r="2" fill="#006C35"/>
                        <path d="M10 10.5h4v3h-4z" fill="#006C35"/>
                    </svg>
                    <span class="font-medium">العربية</span>
                @elseif(app()->getLocale() === 'ur')
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="2" y="4" width="20" height="16" rx="2" fill="#004225"/>
                        <rect x="2" y="4" width="20" height="8" fill="white"/>
                        <path d="M12 12L6 18M12 12L18 18" stroke="#004225" stroke-width="1.5"/>
                        <circle cx="9" cy="15" r="0.8" fill="#004225"/>
                    </svg>
                    <span class="font-medium">اردو</span>
                @else
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="2" y="4" width="20" height="16" rx="2" fill="#012169"/>
                        <path d="M2 4h20v16H2V4z" fill="#012169"/>
                        <path d="M2 4l20 16M22 4L2 20" stroke="white" stroke-width="1.5"/>
                        <path d="M2 4l20 16M22 4L2 20" stroke="#C8102E" stroke-width="0.8"/>
                        <path d="M12 4v16M2 12h20" stroke="white" stroke-width="2.5"/>
                        <path d="M12 4v16M2 12h20" stroke="#C8102E" stroke-width="1.5"/>
                    </svg>
                    <span class="font-medium">English</span>
                @endif
                <svg class="w-4 h-4 ml-2 transition-transform duration-200 group-hover:rotate-180"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </div>
        </button>

        <!-- Dropdown menu -->
        <div class="absolute right-0 z-50 mt-2 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform scale-95 group-hover:scale-100 w-full md:w-56"
             role="menu"
             aria-orientation="vertical"
             aria-labelledby="language-menu-button">
            <div class="py-1" role="none">
                <!-- English Option -->
                <form method="POST" action="{{ route('language.switch') }}" class="block">
                    @csrf
                    <input type="hidden" name="locale" value="en">
                    <button type="submit"
                            class="flex items-center w-full px-4 py-3 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-900 transition-colors duration-150 {{ app()->getLocale() === 'en' ? 'bg-indigo-50 text-indigo-900 font-medium' : '' }}"
                            role="menuitem">
                        <svg class="w-5 h-5 ltr:mr-3 rtl:ml-3" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="2" y="4" width="20" height="16" rx="2" fill="#012169"/>
                            <path d="M2 4h20v16H2V4z" fill="#012169"/>
                            <path d="M2 4l20 16M22 4L2 20" stroke="white" stroke-width="1.5"/>
                            <path d="M2 4l20 16M22 4L2 20" stroke="#C8102E" stroke-width="0.8"/>
                            <path d="M12 4v16M2 12h20" stroke="white" stroke-width="2.5"/>
                            <path d="M12 4v16M2 12h20" stroke="#C8102E" stroke-width="1.5"/>
                        </svg>
                        <div class="flex flex-col items-start">
                            <span class="font-medium">English</span>
                            <span class="text-xs text-gray-500">EN</span>
                        </div>
                        @if(app()->getLocale() === 'en')
                            <svg class="w-4 h-4 ml-auto text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        @endif
                    </button>
                </form>

                <!-- Arabic Option -->
                <form method="POST" action="{{ route('language.switch') }}" class="block">
                    @csrf
                    <input type="hidden" name="locale" value="ar">
                    <button type="submit"
                            class="flex items-center w-full px-4 py-3 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-900 transition-colors duration-150 {{ app()->getLocale() === 'ar' ? 'bg-indigo-50 text-indigo-900 font-medium' : '' }}"
                            role="menuitem">
                        <svg class="w-5 h-5 ltr:mr-3 rtl:ml-3" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="2" y="4" width="20" height="16" rx="2" fill="#006C35"/>
                            <rect x="2" y="4" width="20" height="5.33" fill="#006C35"/>
                            <rect x="2" y="14.67" width="20" height="5.33" fill="#006C35"/>
                            <rect x="2" y="9.33" width="20" height="5.34" fill="white"/>
                            <circle cx="8" cy="12" r="2" fill="#006C35"/>
                            <path d="M10 10.5h4v3h-4z" fill="#006C35"/>
                        </svg>
                        <div class="flex flex-col items-start">
                            <span class="font-medium">العربية</span>
                            <span class="text-xs text-gray-500">AR</span>
                        </div>
                        @if(app()->getLocale() === 'ar')
                            <svg class="w-4 h-4 ml-auto text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        @endif
                    </button>
                </form>

                <!-- Urdu Option -->
                <form method="POST" action="{{ route('language.switch') }}" class="block">
                    @csrf
                    <input type="hidden" name="locale" value="ur">
                    <button type="submit"
                            class="flex items-center w-full px-4 py-3 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-900 transition-colors duration-150 {{ app()->getLocale() === 'ur' ? 'bg-indigo-50 text-indigo-900 font-medium' : '' }}"
                            role="menuitem">
                        <svg class="w-5 h-5 ltr:mr-3 rtl:ml-3" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="2" y="4" width="20" height="16" rx="2" fill="#004225"/>
                            <rect x="2" y="4" width="20" height="8" fill="white"/>
                            <path d="M12 12L6 18M12 12L18 18" stroke="#004225" stroke-width="1.5"/>
                            <circle cx="9" cy="15" r="0.8" fill="#004225"/>
                        </svg>
                        <div class="flex flex-col items-start">
                            <span class="font-medium">اردو</span>
                            <span class="text-xs text-gray-500">UR</span>
                        </div>
                        @if(app()->getLocale() === 'ur')
                            <svg class="w-4 h-4 ml-auto text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        @endif
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom hover effects */
    .group:hover .group-hover\:opacity-100 {
        opacity: 1;
    }
    .group:hover .group-hover\:visible {
        visibility: visible;
    }
    .group:hover .group-hover\:scale-100 {
        transform: scale(1);
    }
    .group:hover .group-hover\:rotate-180 {
        transform: rotate(180deg);
    }
</style>
