import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { google } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/compressor/index.js', 'resources/js/invisible-character.js', 'resources/js/admin/tool-editor.js'],
            refresh: true,
            fonts: [
                // One variable font file (~48 KB) covers weights 400–700, instead of four static files (~96 KB).
                // It is downloaded at build time and served from /build, so visitors never contact Google.
                google('Inter', {
                    weights: ['400..700'],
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
