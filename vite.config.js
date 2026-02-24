import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            // HACK: Temporary solution until the CSS is refactored.
            // input: ['resources/css/app.css', 'resources/js/app.js'],
            input: [
                'resources/css/pages/agent-login.css',
                'resources/css/pages/dashboard.css',
                'resources/css/pages/errors.css',
                'resources/css/pages/index.css',
                'resources/css/pages/login.css',
                'resources/css/pages/relatar.css',
                'resources/css/pages/relatos.css',
                'resources/css/pages/reportsShow.css',
                'resources/css/pages/sobre.css'
            ],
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
