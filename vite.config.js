import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    // server: {
    //     host: '192.168.1.9',      // équivalent à 0.0.0.0
    //     port: 5173,
    // //     // hmr: {
    // //     //     host: '192.168.1.9'
    // //     // }
    // //     host: '0.0.0.0',      // équivalent à 0.0.0.0
    // //     // strictPort: false,
    // },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
