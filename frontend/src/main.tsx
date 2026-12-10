import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import { BrowserRouter } from 'react-router-dom'
import { QueryClient, QueryClientProvider } from '@tanstack/react-query'
import 'leaflet/dist/leaflet.css'
import './index.css'
import App from './App'
import { ProveedorSesion } from './modulos/autenticacion/ContextoSesion'
import { registrarServiceWorker } from './modulos/autenticacion/avisosPush'

const clienteConsultas = new QueryClient()

// Service worker para recibir los avisos push aunque DonaVida esté cerrada
registrarServiceWorker()

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    <QueryClientProvider client={clienteConsultas}>
      <BrowserRouter>
        <ProveedorSesion>
          <App />
        </ProveedorSesion>
      </BrowserRouter>
    </QueryClientProvider>
  </StrictMode>,
)
