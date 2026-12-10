import { useEffect, useState, type ReactNode } from 'react'
import { useQueryClient } from '@tanstack/react-query'
import * as api from './api'
import { desactivarAvisos } from './avisosPush'
import { ContextoSesion } from './sesion'

// Módulo 1 (Mayerli): guarda quién inició sesión y lo comparte con toda la app.
// Las pantallas leen la sesión con useSesion() (está en sesion.ts).

export function ProveedorSesion({ children }: { children: ReactNode }) {
  const clienteConsultas = useQueryClient()
  const [usuario, setUsuario] = useState<api.Usuario | null>(null)
  const [cargando, setCargando] = useState(() => localStorage.getItem('token') !== null)

  // Al abrir la página con un token guardado, se pregunta a la API quién es el usuario.
  useEffect(() => {
    if (localStorage.getItem('token') === null) return
    api
      .obtenerUsuarioActual()
      .then(setUsuario)
      .catch(() => localStorage.removeItem('token'))
      .finally(() => setCargando(false))
  }, [])

  function guardarSesion(token: string, usuarioNuevo: api.Usuario) {
    localStorage.setItem('token', token)
    clienteConsultas.clear()
    setUsuario(usuarioNuevo)
  }

  async function cerrarSesion() {
    try {
      // Primero se quitan los avisos push de este dispositivo (todavía con el token válido)
      await desactivarAvisos().catch(() => undefined)
      await api.cerrarSesion()
    } finally {
      localStorage.removeItem('token')
      clienteConsultas.clear()
      setUsuario(null)
    }
  }

  return (
    <ContextoSesion.Provider value={{ usuario, cargando, guardarSesion, cerrarSesion }}>{children}</ContextoSesion.Provider>
  )
}
