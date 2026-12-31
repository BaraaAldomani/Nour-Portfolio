import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            // Fonts are downloaded and self-hosted at build time, so the running
            // site never reaches out to a third-party CDN.
            fonts: [
                // One family for both scripts, headings and body alike. The plugin
                // fetches Latin only unless told otherwise.
                bunny('Readex Pro', { weights: [400, 600, 700], subsets: ['arabic', 'latin'] }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        host: '0.0.0.0',
        port: 5175,
        strictPort: true,
        // The page is served from :8082 but dev assets come from :5175, so the
        // dev server must both advertise a browser-reachable URL and allow the
        // cross-origin fetches (fonts especially).
        origin: 'http://localhost:5175',
        cors: true,
        // The browser talks to the host-published port, not the container's.
        hmr: { host: 'localhost', port: 5175 },
        watch: {
            usePolling: true,
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
