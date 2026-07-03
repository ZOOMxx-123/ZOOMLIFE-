/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans:    ['Inter', 'ui-sans-serif', 'system-ui'],
                display: ['Space Grotesk', 'ui-sans-serif'],
                mono:    ['JetBrains Mono', 'ui-monospace'],
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
    ],
};