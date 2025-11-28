import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // CSS & SCSS Files
                'resources/scss/app.scss',
                'resources/scss/icons.scss',

                // Node Modules CSS
                'node_modules/nouislider/dist/nouislider.min.css',
                'node_modules/flatpickr/dist/flatpickr.min.css',
                'node_modules/choices.js/public/assets/styles/choices.min.css',
                'node_modules/swiper/swiper-bundle.min.css',
                'node_modules/quill/dist/quill.bubble.css',
                'node_modules/quill/dist/quill.snow.css',
                'node_modules/gridjs/dist/theme/mermaid.min.css',

                // JavaScript Files
                'resources/js/app.js',
                'resources/js/spa-navigation.js',
                'resources/js/config.js',
                'resources/js/layout.js',

                // Page-specific JS
                'resources/js/pages/dashboard.js',
                'resources/js/pages/ecommerce-product.js',
                'resources/js/pages/ecommerce-product-details.js',
                'resources/js/pages/invoice-add.js',
                'resources/js/pages/app-ecommerce-product.js',
                'resources/js/pages/customer-details.js',
                'resources/js/pages/app-ecommerce-seller.js',
                'resources/js/pages/seller-detail.js',
                'resources/js/pages/app-ecommerce-seller-add.js',
                'resources/js/pages/coupons-add.js',
                'resources/js/pages/app-chat.js',
                'resources/js/pages/app-email.js',
                'resources/js/pages/app-calendar.js',
                'resources/js/pages/coming-soon.js',
                'resources/js/pages/widgets.js',
                'resources/js/pages/toasts.js',

                // Component JS - Maps
                'resources/js/components/maps-google.js',
                'resources/js/components/maps-vector.js',
                'resources/js/components/maps-canada.js',
                'resources/js/components/maps-iraq.js',
                'resources/js/components/maps-russia.js',
                'resources/js/components/maps-spain.js',
                'resources/js/components/maps-us-aea-en.js',
                'resources/js/components/maps-us-lcc-en.js',
                'resources/js/components/maps-us-mill-en.js',

                // Component JS - Tables & Forms
                'resources/js/components/table-gridjs.js',
                'resources/js/components/form-clipboard.js',
                'resources/js/components/form-flatepicker.js',
                'resources/js/components/form-wizard.js',
                'resources/js/components/form-fileupload.js',
                'resources/js/components/form-quilljs.js',
                'resources/js/components/form-slider.js',

                // Component JS - Charts
                'resources/js/components/apexchart-area.js',
                'resources/js/components/apexchart-bar.js',
                'resources/js/components/apexchart-bubble.js',
                'resources/js/components/apexchart-candlestick.js',
                'resources/js/components/apexchart-column.js',
                'resources/js/components/apexchart-heatmap.js',
                'resources/js/components/apexchart-line.js',
                'resources/js/components/apexchart-mixed.js',
                'resources/js/components/apexchart-timeline.js',
                'resources/js/components/apexchart-boxplot.js',
                'resources/js/components/apexchart-treemap.js',
                'resources/js/components/apexchart-pie.js',
                'resources/js/components/apexchart-radar.js',
                'resources/js/components/apexchart-radialbar.js',
                'resources/js/components/apexchart-scatter.js',
                'resources/js/components/apexchart-polar-area.js',

                // Component JS - Extended
                'resources/js/components/extended-rating.js',
                'resources/js/components/extended-sweetalert.js',
            ],
            refresh: true,
        }),
    ],

    // SCSS Configuration
    css: {
        preprocessorOptions: {
            scss: {
                api: 'modern-compiler',
                silenceDeprecations: [
                    'import',
                    'global-builtin',
                    'color-functions',
                    'mixed-decls',
                    'slash-div'
                ],
            },
        },
    },

    // Build Configuration
    build: {
        manifest: true,
        outDir: 'public/build',
        assetsDir: 'assets',
        minify: 'esbuild',
        sourcemap: false,

        rollupOptions: {
            output: {
                // Manual chunk splitting
                manualChunks(id) {
                    if (id.includes('node_modules')) {
                        if (id.includes('apexcharts')) {
                            return 'vendor-charts';
                        }
                        if (id.includes('bootstrap') || id.includes('jquery')) {
                            return 'vendor-core';
                        }
                        if (id.includes('swiper') || id.includes('flatpickr') || id.includes('choices')) {
                            return 'vendor-ui';
                        }
                        return 'vendor';
                    }
                },

                // Asset file naming
                assetFileNames: (assetInfo) => {
                    // Fonts
                    if (assetInfo.name && assetInfo.name.match(/\.(woff|woff2|eot|ttf|otf)$/)) {
                        return 'fonts/[name][extname]';
                    }

                    // SVG fonts
                    if (assetInfo.name && assetInfo.name.match(/\.svg$/) && assetInfo.name.includes('boxicons')) {
                        return 'fonts/[name][extname]';
                    }

                    // Images
                    if (assetInfo.name && assetInfo.name.match(/\.(png|jpe?g|gif|webp|avif|svg)$/)) {
                        return 'images/[name]-[hash][extname]';
                    }

                    // CSS files
                    if (assetInfo.name && assetInfo.name.match(/\.css$/)) {
                        return 'css/[name]-[hash][extname]';
                    }

                    return 'assets/[name]-[hash][extname]';
                },

                chunkFileNames: 'js/[name]-[hash].js',
                entryFileNames: 'js/[name]-[hash].js',
            },
        },

        chunkSizeWarningLimit: 1000,
        cssCodeSplit: true,
        reportCompressedSize: true,
        cssMinify: true,
        target: 'es2020',
    },

    // Resolve Configuration
    resolve: {
        alias: {
            '$': 'jquery',
            'jQuery': 'jquery',
            '@': '/resources/js',
            '@css': '/resources/scss',
            '~bootstrap': '/node_modules/bootstrap',
        },
    },

    // Optimization Configuration
    optimizeDeps: {
        include: [
            'jquery',
            'bootstrap',
            'prismjs',
            'swiper',
            'clipboard',
            'choices.js',
            'flatpickr',
            'quill',
            'gridjs',
            'nouislider',
            'apexcharts',
        ],
        force: true,
    },

    // Development Server
    server: {
        hmr: {
            host: 'localhost',
        },
        watch: {
            usePolling: true,
        },
        cors: true,
    },

    // Production optimizations
    esbuild: {
        drop: process.env.NODE_ENV === 'production' ? ['console', 'debugger'] : [],
    },
});
