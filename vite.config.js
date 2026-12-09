import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from 'path';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/scss/app.scss',
                'resources/scss/admin.scss',
                'resources/js/app.js',
                'resources/js/admin.js',
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '@fortawesome': path.resolve(__dirname, 'node_modules/@fortawesome'),
        },
    },
    css: {
        preprocessorOptions: {
            scss: {
                silenceDeprecations: ['import', 'global-builtin', 'color-functions', 'if-function'],
            },
        },
    },
    build: {
        // Code splitting for better caching
        rollupOptions: {
            output: {
                manualChunks: (id) => {
                    if (id.includes('node_modules/bootstrap') || id.includes('node_modules/@popperjs')) {
                        return 'vendor';
                    }
                },
            },
        },
        // Minify for production
        minify: 'terser',
        terserOptions: {
            compress: {
                drop_console: true,
                drop_debugger: true,
                unused: true,
            },
            mangle: true,
            format: {
                comments: false,
            },
        },
        cssMinify: true,
        cssCodeSplit: true,
        // Performance optimization
        sourcemap: false,
        reportCompressedSize: true,
        chunkSizeWarningLimit: 600,
        target: 'es2020',
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
