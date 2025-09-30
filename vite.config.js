import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import browserSync from 'vite-plugin-browser-sync'; 

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/views/layouts/main.blade.php'],
            refresh: true,
        }),
        browserSync({
            proxy: 'http://localhost:8000', // Sesuaikan dengan URL Laravel kamu
            files: [
                'app/**/*.php',
                'resources/views/**/*.php',
                'public/**/*',
                'resources/js/**/*.js',
                'resources/css/**/*.css',
                'routes/**/*.php',
            ],
            open: false, // Biar gak auto-buka tab baru
            reloadDelay: 1000, // Delay sebelum refresh (opsional)
        }),
    ],
});
