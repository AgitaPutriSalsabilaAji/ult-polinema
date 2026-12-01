
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',

                'resources/css/beranda.css',
                'resources/css/faq.css',
                'resources/css/layanan.css',

                'resources/js/beranda.js',

                'resources/css/cek-status.css',
                'resources/js/cek-status.js',

                'resources/css/form_pengajuan.css',
                'resources/js/form_pengajuan.js',

                'resources/css/detail_pengajuan.css',
                'resources/js/detail_pengajuan.js',

                'resources/js/auth.js',

                'resources/css/pengajuan_berhasil.css',

                'resources/css/adminlte.css',
                'resources/js/adminlte.js',
                'resources/js/dashboard.js',
            ],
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
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
