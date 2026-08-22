import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/layouts/app.css',
                'resources/css/homepage.css',
                // Dimuat terakhir: kelas utilitas menggantikan atribut style="...",
                // jadi urutannya harus mengalahkan aturan komponen.
                'resources/css/partials/utilitas.css',
                'resources/js/app.js',
                'resources/js/homepage.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
