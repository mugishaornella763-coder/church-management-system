import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                navy: {
                    50: '#f0f4f9',
                    100: '#d9e2ef',
                    200: '#b3c8df',
                    300: '#86a8c9',
                    400: '#5a88b3',
                    500: '#3a6d9e',
                    600: '#1e4d7a',
                    700: '#163d63',
                    800: '#0f2d4a',
                    900: '#0a1e33',
                    950: '#061221',
                },
            },
        },
    },

    plugins: [forms],
};
