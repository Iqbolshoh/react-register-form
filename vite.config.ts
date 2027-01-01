import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

// The PHP API (public/*.php) runs on its own PHP server, e.g. `php -S localhost:3000 -t public`.
// Both `npm run dev` and `npm run preview` forward every *.php request to it.
const phpServer = process.env.PHP_SERVER || 'http://localhost:3000';
const phpProxy = {
  '^/[^/]+\\.php$': {
    target: phpServer,
    changeOrigin: true,
  },
};

// https://vitejs.dev/config/
export default defineConfig({
  plugins: [react()],
  server: {
    proxy: phpProxy,
  },
  preview: {
    proxy: phpProxy,
  },
  optimizeDeps: {
    exclude: ['lucide-react'],
  },
});
