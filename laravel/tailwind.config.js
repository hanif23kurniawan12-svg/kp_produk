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
            colors: {
                // Warna brand Apotek Kinanthi (Palette Baru)
                'kinanthi': {
                    'dark': '#051F20',    // hijau tua gelap (teks heading/aksen gelap)
                    'darker': '#0B2B26',  // hijau gelap kehitaman (footer/navigasi jika gelap)
                    'mid': '#163832',     // hijau tua sedang (elemen sekunder)
                    'leaf': '#235347',    // hijau daun tua (tombol, ikon, highlight)
                    'sage': '#8EB69B',    // hijau sage/tosca muda (aksen lembut, badge)
                    'mint': '#DAF1DE',    // hijau mint sangat muda (background utama/gradasi)
                },
                'brand': {
                    50: '#DAF1DE',  // hijau mint sangat muda
                    100: '#DAF1DE',
                    200: '#8EB69B', // hijau sage/tosca muda
                    300: '#8EB69B',
                    400: '#235347',
                    500: '#235347', // hijau daun tua
                    600: '#163832', // hijau tua sedang
                    700: '#163832',
                    800: '#235347', // Brand utama (tombol, ikon)
                    900: '#0B2B26', // hijau gelap kehitaman
                    950: '#051F20', // hijau tua gelap
                },
            },
            fontFamily: {
                'sans': ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            animation: {
                'fade-in': 'fadeIn 0.5s ease-in-out',
                'slide-up': 'slideUp 0.4s ease-out',
                'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
        },
    },
    plugins: [],
};
