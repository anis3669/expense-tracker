import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
  plugins: [vue(), tailwindcss()],
  server: {
    port: 5173,
    // forwards /api calls to `php artisan serve` so no CORS setup is needed in development
    proxy: { '/api': 'http://127.0.0.1:8000' },
  },
})
