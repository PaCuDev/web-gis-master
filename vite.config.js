import { defineConfig } from 'vite';
import laravel, { refreshPaths } from 'laravel-vite-plugin';

export default defineConfig({
    test: {
        globals: true, // Permite usar "describe", "test", etc., sin importar
        environment: 'jsdom', // Simula un DOM en un entorno de Node.js
        setupFiles: './tests/Frontend/setup.js', // Archivo opcional para inicializar configuraciones
    },
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/components/map.css',
                'resources/js/app.js',
                'resources/js/components/map.js',
                'resources/js/components/map_report.js',
                'resources/js/components/map_report_operacional.js',
            ],
            refresh: [
                ...refreshPaths,
                'app/Http/Livewire/**',
            ],
        }),
    ],
});