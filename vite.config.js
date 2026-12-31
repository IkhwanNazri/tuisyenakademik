import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            // inertia.js = aplikasi Vue; app.js = skrip lama (Alpine)
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/inertia.js', 'resources/css/rumah.css', 'resources/js/rumah.js'],
            refresh: true,
        }),
        vue(),
    ],
});
