import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        "./index.php", // Add this since your index.php is in root
        "./*.php", // Scan root PHP files
    ],
    darkMode: 'class',
    theme: {
        extend: {
            fontFamily: {
                // Primary 'sans' font stack - Tajawal for Arabic, Raleway for English
                sans: [
                    'Tajawal', // This gets prioritized for Arabic text
                    'Raleway', // This is for English/Latin
                    'ui-sans-serif',
                    'system-ui',
                ],
                // Display font for headlines
                display: ['Raleway', 'Tajawal', 'ui-sans-serif', 'system-ui'],
            },
        },
        screens: {
            'sm': '640px',
            'md': '768px',
            'lg': '1024px',
            'xl': '1280px',
            '2xl': '1536px',
        },
    },
    plugins: [
        forms,
        typography,
        require('tailwindcss-rtl'),
    ],
    safelist: [
        // Responsive breakpoints
        {
            pattern: /^(sm):/,
            variants: ['sm'],
        },
        {
            pattern: /^(md):/,
            variants: ['md'],
        },
        {
            pattern: /^(lg):/,
            variants: ['lg'],
        },
        {
            pattern: /^(xl):/,
            variants: ['xl'],
        },
        {
            pattern: /^(2xl):/,
            variants: ['2xl'],
        },

        // Common responsive display classes
        {
            pattern: /^(sm|md|lg|xl|2xl):(block|hidden|flex|inline|inline-block|inline-flex|grid|table|contents)$/,
        },

        // Responsive grid classes
        {
            pattern: /^(sm|md|lg|xl|2xl):(grid-cols-|col-span-|gap-)/,
        },

        // Responsive flexbox classes
        {
            pattern: /^(sm|md|lg|xl|2xl):(flex-|justify-|items-|content-|self-|order-)/,
        },

        // Responsive spacing (margin/padding)
        {
            pattern: /^(sm|md|lg|xl|2xl):(m-|p-|mx-|my-|px-|py-|mt-|mr-|mb-|ml-|pt-|pr-|pb-|pl-)/,
        },

        // Responsive sizing (width/height)
        {
            pattern: /^(sm|md|lg|xl|2xl):(w-|h-|min-w-|max-w-|min-h-|max-h-)/,
        },

        // Responsive positioning
        {
            pattern: /^(sm|md|lg|xl|2xl):(top-|right-|bottom-|left-|inset-)/,
        },

        // Responsive typography
        {
            pattern: /^(sm|md|lg|xl|2xl):(text-|font-|leading-|tracking-)/,
        },

        // Responsive background
        {
            pattern: /^(sm|md|lg|xl|2xl):(bg-)/,
        },

        // Responsive border
        {
            pattern: /^(sm|md|lg|xl|2xl):(border-|rounded-)/,
        },

        // Responsive shadow
        {
            pattern: /^(sm|md|lg|xl|2xl):(shadow-)/,
        },

        // Responsive opacity
        {
            pattern: /^(sm|md|lg|xl|2xl):(opacity-)/,
        },

        // Responsive transform
        {
            pattern: /^(sm|md|lg|xl|2xl):(scale-|rotate-|translate-|skew-)/,
        },

        // Responsive transition
        {
            pattern: /^(sm|md|lg|xl|2xl):(transition-|duration-|ease-|delay-)/,
        },

        // Responsive z-index
        {
            pattern: /^(sm|md|lg|xl|2xl):(z-)/,
        },

        // Responsive overflow
        {
            pattern: /^(sm|md|lg|xl|2xl):(overflow-)/,
        },

        // Responsive visibility
        {
            pattern: /^(sm|md|lg|xl|2xl):(visible|invisible)$/,
        },

        // Responsive container
        {
            pattern: /^(sm|md|lg|xl|2xl):container$/,
        },

        // Specific commonly used responsive classes
        'md:hidden',
        'md:flex',
        'lg:hidden',
        'lg:flex',
        'md:block',
        'lg:block',
        'md:grid',
        'lg:grid',
    ],
};
