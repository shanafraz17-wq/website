import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    theme: {
        extend: {
            colors: {
                'brand-primary': '#FFFFFF',
                'brand-secondary': '#1A237E', // Dark Blue
                'brand-accent': '#D32F2F', // Red
                'brand-text': '#212121',
                'brand-divider': '#E0E0E0',
            },
            animation: {
                marquee: 'marquee 25s linear infinite',
            },
            keyframes: {
                marquee: {
                    '0%': { transform: 'translateX(100%)' },
                    '100%': { transform: 'translateX(-100%)' },
                },
            },
        },
    },
    plugins: [],
};