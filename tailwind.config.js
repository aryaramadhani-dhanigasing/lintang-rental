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
                'canvas': '#F4F7FB',
                'on-canvas': '#0F172A',
                'surface': '#FFFFFF',
                'on-surface': '#0F172A',
                'on-surface-muted': '#475569',
                'on-surface-subtle': '#94A3B8',
                'border-crisp': '#E2E8F0',
                'border-seat': '#CBD5E1',
                'navy': '#0B192C',
                'on-navy': '#FFFFFF',
                'navy-elevated': '#132A4A',
                'on-navy-muted': '#CBD5E1',
                'electric-cyan': '#0284C7',
                'electric-cyan-hover': '#0369A1',
                'electric-cyan-soft': '#E0F2FE',
                'on-electric-cyan-soft': '#003351',
                'vibrant-orange': '#F97316',
                'vibrant-orange-soft': '#FFF7ED',
                'on-vibrant-orange-soft': '#783200',
                'emerald-verified': '#10B981',
                'emerald-verified-soft': '#ECFDF5',
                'on-emerald-verified-soft': '#003824',
                'route-cobalt': '#2563EB',
            },
            fontFamily: {
                sans: ['Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                headline: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                title: ['Inter', ...defaultTheme.fontFamily.sans],
                body: ['Inter', ...defaultTheme.fontFamily.sans],
                label: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                'control': '12px',
                'card': '16px',
            },
            boxShadow: {
                'card': '0 4px 20px -2px rgba(11, 25, 44, 0.06)',
            },
        },
    },

    plugins: [forms],
};
