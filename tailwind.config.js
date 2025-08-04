/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                'priority-high-bg': '#fecaca',
                'priority-high-text': '#991b1b',
                'priority-medium-bg': '#fed7aa',
                'priority-medium-text': '#9a3412',
                'priority-low-bg': '#d1fae5',
                'priority-low-text': '#065f46',
                'brand-primary': '#4f46e5',
                'brand-secondary': '#6b7280',
            },
            fontFamily: {
                sans: ['Instrument Sans', 'ui-sans-serif', 'system-ui'],
            },
        },
    },

    plugins: [
        require('@tailwindcss/forms'),
    ],
};
