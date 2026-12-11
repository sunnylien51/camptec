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
    // 字級 token 一律保留，供 md:/lg: 變體與尚未用到的 class（對齊 Figma style：d / h / b）
    safelist: [
        {
            pattern: /^text-(d[1-2]|h[1-3]|b[1-3])$/,
            variants: ['md', 'lg'],
        },
    ],
    theme: {
        screens: {
            'md': '800px',
            'lg': '1200px',
        },
        extend: {
            // 色值對齊 Figma Local Color Styles（main1–3、gray1–5、bg）
            colors: {
                main1: '#1B3A3A',        // Figma main1
                'main1-deep': '#0F2626', // Figma 主按鈕 hover
                main2: '#70ACB2',        // Figma main2
                main3: '#E79A57',        // Figma main3
                gray5: '#3F4748',        // Figma gray5
                gray4: '#7B8788',        // Figma gray4
                gray3: '#7B7C7D',
                gray2: '#C7C7C7',
                gray1: '#E1E2E2',
                bg: '#F2F1EE',           // Figma bg
            },
            fontFamily: {
                sans: ['Outfit', 'sans-serif'],
            },
        },
    },
    plugins: [],
};
