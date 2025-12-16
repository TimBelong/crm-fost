import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/dt-search.js',
                'resources/js/echo-pusher.js',
            ],
            refresh: true,
        }),
    ],
});
