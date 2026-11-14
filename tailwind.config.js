/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './source/**/*.blade.php',
        './source/**/*.js',
        './source/**/*.php',
        './source/**/*.html',
        './source/**/*.md',
        './config.php',
    ],
    theme: {
        screens: {
            'md': '800px',
            'lg': '1200px',
        },
        extend: {
            colors: {
                main1: '#3A3835',
                main2: '#6E9EAF',
                main3: '#C9A96A',
                gray5: '#252322',
                gray4: '#666666',
                gray3: '#7B7C7D',
                gray2: '#C0C0C0',
                gray1: '#E6E4E4',
                bg: '#F3F4F4',
            },
            fontFamily: {
                sans: ['Poppins', 'Noto Sans TC', 'sans-serif'],
                serif: ['Cormorant Infant', 'Noto Serif TC', 'serif'],
            },
        },
    },
    plugins: [],
};
