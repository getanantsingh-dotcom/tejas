import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            animation: {
                'gradient-x': 'gradient-x 6s ease infinite',
                'gradient-y': 'gradient-y 6s ease infinite',
            },
            keyframes: {
                'gradient-x': {
                    '0%, 100%': { 'background-position': '0% 50%' },
                    '50%': { 'background-position': '100% 50%' },
                },
                'gradient-y': {
                    '0%, 100%': { 'background-position': '50% 0%' },
                    '50%': { 'background-position': '50% 100%' },
                },
            },
        },
    },

    safelist: [
        // ✅ All dynamic gradient & color combinations allowed in your Blade files
        {
            pattern: /(from|to|via)-(green|emerald|yellow|orange|red|blue|indigo|purple|pink)-(100|200|300|400|500|600|700)/,
            variants: ['hover', 'focus'],
        },
        {
            pattern: /(bg|text)-(green|yellow|orange|red|blue|indigo|purple|pink)-(100|200|300|400|500|600|700)/,
            variants: ['hover', 'focus'],
        },
        {
            pattern: /(border|shadow)-(green|yellow|orange|red|blue|indigo|purple|pink)-(100|200|300|400|500|600|700)/,
            variants: ['hover', 'focus'],
        },
    ],

    plugins: [forms],
};
