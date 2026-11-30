import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './storage/framework/views/*.php',
    ],

    theme: {
        extend: {
            colors: {
                medical: {
                    50: '#ecfdf5',
                    100: '#d1fae5',
                    200: '#a7f3d0',
                    300: '#6ee7b7',
                    400: '#34d399',
                    500: '#10b981',
                    600: '#059669',
                    700: '#047857',
                    800: '#065f46',
                    900: '#064e3b',
                    950: '#022c22',
                },
                healthRed: {
                    50: '#fef2f2',
                    100: '#fee2e2',
                    500: '#ef4444',
                    600: '#dc2626',
                    700: '#b91c1c',
                },
            },

            fontFamily: {
                sans: [
                    '"Plus Jakarta Sans Variable"',
                    ...defaultTheme.fontFamily.sans,
                ],
                display: [
                    '"Outfit Variable"',
                    '"Plus Jakarta Sans Variable"',
                    ...defaultTheme.fontFamily.sans,
                ],
            },

            boxShadow: {
                soft: '0 4px 20px -4px rgba(6, 78, 59, 0.06), 0 2px 8px -2px rgba(6, 78, 59, 0.03)',
                card: '0 10px 30px -6px rgba(5, 150, 105, 0.10), 0 4px 12px -2px rgba(15, 23, 42, 0.04)',
                elevated: '0 20px 40px -10px rgba(4, 120, 87, 0.18), 0 8px 16px -6px rgba(15, 23, 42, 0.05)',
            },
        },
    },

    plugins: [],
};
