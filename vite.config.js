import { existsSync, readdirSync } from 'node:fs';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

const previewStyles = existsSync('resources/css/catalog/previews')
    ? readdirSync('resources/css/catalog/previews')
        .filter((file) => file.endsWith('.css'))
        .map((file) => `resources/css/catalog/previews/${file}`)
    : [];

const previewScripts = existsSync('resources/js/catalog/previews')
    ? readdirSync('resources/js/catalog/previews')
        .filter((file) => file.endsWith('.js'))
        .map((file) => `resources/js/catalog/previews/${file}`)
    : [];

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/filament/admin/theme.css',
                'resources/css/catalog-preview.css',
                'resources/js/app.js',
                'resources/js/admin.js',
                'resources/js/catalog-preview.js',
                ...previewStyles,
                ...previewScripts,
            ],
            refresh: true,
            fonts: [
                bunny('Syne', {
                    weights: [600, 700, 800],
                }),
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
                bunny('Plus Jakarta Sans', {
                    weights: [400, 500, 600, 700, 800],
                }),
                bunny('JetBrains Mono', {
                    weights: [400, 500, 600],
                }),
                bunny('Inter', {
                    weights: [400, 500, 600, 700, 800, 900],
                }),
                bunny('Instrument Serif', {
                    weights: [400],
                    styles: ['normal', 'italic'],
                }),
                bunny('Fraunces', {
                    weights: [400, 500, 600, 700, 800, 900],
                    styles: ['normal', 'italic'],
                }),
                bunny('Cormorant Garamond', {
                    weights: [300, 400, 500, 600, 700],
                    styles: ['normal', 'italic'],
                }),
                bunny('Space Grotesk', {
                    weights: [400, 500, 600, 700],
                }),
                bunny('Bebas Neue', {
                    weights: [400],
                }),
                bunny('Playfair Display', {
                    weights: [400, 500, 600, 700, 800, 900],
                    styles: ['normal', 'italic'],
                }),
                bunny('Anton', {
                    weights: [400],
                }),
                bunny('Space Mono', {
                    weights: [400, 700],
                }),
                bunny('Lora', {
                    weights: [400, 500, 600, 700],
                    styles: ['normal', 'italic'],
                }),
                bunny('Cardo', {
                    weights: [400],
                    styles: ['normal', 'italic'],
                }),
                bunny('Newsreader', {
                    weights: [400, 500, 600, 700, 800],
                    styles: ['normal', 'italic'],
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
