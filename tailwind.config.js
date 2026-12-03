export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                navy: '#0F172A',
                royal: '#2563EB',
                industrial: '#F59E0B',
                canvas: '#F8FAFC',
                surface: '#FFFFFF',
                ink: '#1E293B',
                line: '#E2E8F0',
            },
            fontFamily: {
                sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
            },
        },
    },
    plugins: [],
};