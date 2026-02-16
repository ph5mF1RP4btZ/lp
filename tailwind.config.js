/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./index.html",
        "./*.js",
    ],
    theme: {
        extend: {
            colors: {
                primary: '#E60012', // Radiant Red from reference
                secondary: '#F5F5F5', // Light Gray
                text: '#333333',
                line: '#06C755', // LINE Brand Color
            },
            fontFamily: {
                sans: ['"Noto Sans JP"', 'sans-serif'],
            },
            keyframes: {
                fadeInUp: {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                }
            },
            animation: {
                'fade-in-up': 'fadeInUp 1s ease-out forwards',
            }
        },
    },
    plugins: [],
}
