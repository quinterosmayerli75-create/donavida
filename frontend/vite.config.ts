import react from '@vitejs/plugin-react'
import tailwindcss from '@tailwindcss/vite'
import { defineConfig } from 'vite'

export default defineConfig({
  plugins: [react(), tailwindcss()],
  server: {
    // Permite abrir la app desde un túnel HTTPS (por ejemplo https://algo.trycloudflare.com)
    // para probar en el celular. Ver "Probar en el celular" en el README.
    allowedHosts: ['.trycloudflare.com'],
    // Con VITE_API_URL=/api, la página y la API salen por la misma dirección:
    // Vite pasa estas rutas a Laravel (php artisan serve en el puerto 8000).
    proxy: {
      '/api': 'http://localhost:8000',
      '/storage': 'http://localhost:8000',
    },
  },
})
