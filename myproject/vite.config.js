import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

const codespaceName = process.env.CODESPACE_NAME;
const forwardingDomain = process.env.GITHUB_CODESPACES_PORT_FORWARDING_DOMAIN;
const codespaces = codespaceName && forwardingDomain
    ? {
          appHost: `${codespaceName}-8000.${forwardingDomain}`,
          viteHost: `${codespaceName}-5173.${forwardingDomain}`,
      }
    : null;

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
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
        host: codespaces ? '0.0.0.0' : undefined,
        port: codespaces ? 5173 : undefined,
        strictPort: codespaces ? true : undefined,
        origin: codespaces ? `https://${codespaces.viteHost}` : undefined,
        cors: codespaces ? { origin: `https://${codespaces.appHost}` } : undefined,
        allowedHosts: codespaces ? [codespaces.viteHost] : undefined,
        hmr: codespaces
            ? {
                  host: codespaces.viteHost,
                  protocol: 'wss',
                  clientPort: 443,
              }
            : undefined,
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
