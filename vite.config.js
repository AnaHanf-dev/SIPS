import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // CSS
                'resources/css/app.css',
                'resources/css/index.css', 
                'resources/css/login.css', 
                'resources/css/logint.css',
                'resources/css/home.css',
                'resources/css/painel.css',
                'resources/css/perfil.css',

                // JS 
                'resources/js/app.js', 
                'resources/js/logint.js',
                'resources/js/login.js', 
                'resources/js/painel_funcionarios.js',
                'resources/js/painel_patrimonios.js',
                'resources/js/perfil.js',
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
