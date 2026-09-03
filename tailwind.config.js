import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    DEFAULT: '#0AB600',
                    hover: '#089A00',
                    subtle: 'rgba(10, 182, 0, 0.07)',
                    muted: 'rgba(10, 182, 0, 0.12)',
                },
                brand: {
                    DEFAULT: '#0AB600',
                    hover: '#089A00',
                    dark: '#065F00',
                    subtle: 'rgba(10, 182, 0, 0.08)',
                    muted: 'rgba(10, 182, 0, 0.15)',
                },
                hero: {
                    dark: '#0F1A12',
                    mid: '#132A18',
                    accent: '#0AB600',
                },
                surface: {
                    DEFAULT: '#FFFFFF',
                    alt: '#F1F3F5',
                    raised: '#FAFBFC',
                },
                border: {
                    DEFAULT: '#E5E7EB',
                    subtle: '#F0F1F3',
                    strong: '#D1D5DB',
                }
            }
        },
    },

    plugins: [forms],
};
