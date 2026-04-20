/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                heading: ['Rajdhani', 'sans-serif'],
                gothic: ['Cinzel', 'serif'],
                body: ['Inter', 'sans-serif'],
            },
            colors: {
                bg: {
                    deep: '#050914',
                    card: '#0a0f1e',
                    glass: 'rgba(10, 15, 30, 0.85)',
                },
                system: {
                    blue: '#00A8FF',
                    purple: '#9D00FF',
                    gold: '#FFD700',
                    danger: '#FF3333',
                },
                primary: '#00A8FF',
                secondary: '#9D00FF',
                accent: '#FFD700',
            },
            animation: {
                float: 'float 4s ease-in-out infinite',
                'pulse-glow': 'pulse-glow 2s ease-in-out infinite',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-5px)' },
                },
                'pulse-glow': {
                    '0%, 100%': { boxShadow: '0 0 5px #00A8FF' },
                    '50%': { boxShadow: '0 0 15px #00A8FF, 0 0 5px #9D00FF' },
                },
            },
        },
    },
    plugins: [],
};
