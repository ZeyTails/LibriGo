import { defineConfig, loadEnv } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), '');
    const appUrl = env.APP_URL || '';
    const resolvedHost = (() => {
        if (!appUrl) return '';
        const withScheme = appUrl.match(/^https?:\/\//i) ? appUrl : `http://${appUrl}`;
        try {
            const url = new URL(withScheme);
            return url.hostname;
        } catch {
            return '';
        }
    })();
    const host = env.VITE_DEV_SERVER_HOST || resolvedHost || 'localhost';
    const port = Number(env.VITE_DEV_SERVER_PORT || 5172);
    const fullReload = env.VITE_FULL_RELOAD === 'true';

    return {
        server: {
            host,
            port,
            strictPort: true,
            hmr: { host },
        },
        plugins: [
            laravel({
                input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/reader.js'],
                refresh: true,
            }),
        ],
    }
});
