import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/tokens.css', 'resources/css/base.css', 'resources/css/components.css', 'resources/css/shell.css', 'resources/css/pages.css', 'resources/css/motion.css', 'resources/css/auth.css', 'resources/css/print.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
