import {defineConfig} from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.js'],
            refresh: true,
        }),
    ],
    //servidor local
    server: {
        hmr: {
            host: 'localhost',
            protocol: 'ws',
            port: 3000
        }
    },
    // servidor en red
    // server: {
    //     hmr: {
    //         host: '0.0.0.0',
    //         port: 5173,
    //         hmr: {
    //             host: '192.168.1.16', // IP de tu servidor Laravel en la red
    //             protocol: 'ws',
    //         },
    //     }
    // },
    // build: {
    //     commonjsOptions: {
    //         transformMixedEsModules: true
    //     }
    // }
});
