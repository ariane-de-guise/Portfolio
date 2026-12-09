import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Inter', {
                    variable: '--police-texte',
                    weights: [400, 500, 600],
                    preload: [{ weight: 400 }],
                }),
                bunny('Bricolage Grotesque', {
                    variable: '--police-titre',
                    weights: [600, 800],
                    preload: [{ weight: 800 }],
                }),
                bunny('Caveat', {
                    variable: '--police-main',
                    weights: [600],
                    preload: false,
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
