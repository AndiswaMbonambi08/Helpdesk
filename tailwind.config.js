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
            colors: {
                brand: {
                    50: '#eaf2fd', 100: '#d5e5fb', 200: '#abcbf7', 300: '#7cabf0', 400: '#4f8fe8',
                    500: '#2a7de1', 600: '#1a6fdb', 700: '#1559b0', 800: '#104489',
                },
            },
            fontFamily: {
                sans: ['Raleway', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
