import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/home.css',
                'resources/css/services.css',
                'resources/css/contact.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
});