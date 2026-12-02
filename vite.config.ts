import { fileURLToPath } from 'node:url';
import * as path from "node:path";
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import inertia from '@inertiajs/vite';
import vue from '@vitejs/plugin-vue';


const __filename = fileURLToPath(import.meta.url);
const __dirname  = path.dirname(__filename);
export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.ts'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        inertia(),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        tailwindcss(),

    ],
    resolve: {
        alias: [
            {
                find: '@shared',
                replacement: path.resolve(__dirname, 'resources/js/shared'),
            },
            {
                find: '@pages',
                replacement: path.resolve(__dirname, 'resources/js/pages'),
            },
            {
                find: '@widgets',
                replacement: path.resolve(__dirname, 'resources/js/widgets'),
            },
            {
                find: '@entities',
                replacement: path.resolve(__dirname, 'resources/js/entities'),
            },
            {
                find: '@features',
                replacement: path.resolve(__dirname, 'resources/js/features'),
            },
            {
                find: '@',
                replacement: path.resolve(__dirname, 'resources/js'),
            },
        ],
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
