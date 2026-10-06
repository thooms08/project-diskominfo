import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/index.css',
                'resources/css/auth/login.css',
                'resources/css/dashboard/document/generate/pdf-all.css',
                'resources/css/dashboard/document/generate/pdf-koran.css',
                'resources/css/dashboard/document/generate/pdf-medsos.css',
                'resources/css/dashboard/document/generate/pdf-rekomendasi.css',
                'resources/js/app.js',
                'resources/js/index.js',
                'resources/js/auth/login.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
