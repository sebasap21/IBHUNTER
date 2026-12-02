/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/partials/header.blade.php',
        './resources/views/navegacion/index.blade.php',
    ],
    corePlugins: {
        preflight: false,
    },
    important: true,
    prefix: 'tw-',
    theme: {
        extend: {},
    },
    plugins: [],
};
