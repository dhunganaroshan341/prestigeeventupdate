import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { viteStaticCopy } from 'vite-plugin-static-copy';

export default defineConfig({
    build: {
        manifest: true,
        outDir: 'public/build/',
        cssCodeSplit: true,
        rollupOptions: {
            output: {
                assetFileNames: (asset) => {
                    if (asset.name?.endsWith('.css')) {
                        return 'css/[name].min.css';
                    }
                    return 'icons/[name]';
                },
                entryFileNames: 'js/[name].js',
            },
        },
    },
    plugins: [
        laravel({
            input: [
                'resources/scss/bootstrap.scss',
                'resources/scss/icons.scss',
                'resources/scss/app.scss',
                'resources/js/app.js', // main JS
                // 'resources/js/pages/testimonial-crud.js', // add your JS page
            ],
            refresh: true,
            watch: {
                ignored: ['**/vendor/**', '**/node_modules/**'], // prevent ENOSPC
            },
        }),
        viteStaticCopy({
            targets: [
                { src: 'resources/fonts', dest: '' },
                { src: 'resources/images', dest: '' },
                { src: 'resources/json', dest: '' },
                { src: 'resources/libs', dest: '' },
            ],
        }),
    ],
});
