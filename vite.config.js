import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [vue(), tailwindcss()],
    publicDir: 'resources/public',
    build: {
        outDir: 'dist',
        rollupOptions: {
            input: 'resources/js/app.js',
            output: {
                entryFileNames: 'app.js',
                assetFileNames: (assetInfo) =>
                    assetInfo.names?.some((name) => name.endsWith('.css'))
                        ? 'app.css'
                        : 'assets/[name][extname]',
            },
        },
    },
});
