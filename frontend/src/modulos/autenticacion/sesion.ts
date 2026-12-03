import { createContext, useContext } from 'react'
import type * as api from './api'

// Módulo 1 (Mayerli): datos de la sesión que comparte toda la app.
// Cualquier pantalla puede usar: const { usuario, cerrarSesion } = useSesion()
// (El proveedor está en ContextoSesion.tsx; aquí solo lo que no es un componente.)

export interface ValorSesion {
  usuario: api.Usuario | null
  cargando: boolean
  guardarSesion: (token: string, usuario: api.Usuario) => void
  cerrarSesion: () => Promise<void>
}

export const ContextoSesion = createContext<ValorSesion | null>(null)

export function useSesion(): ValorSesion {
  const valor = useContext(ContextoSesion)
  if (valor === null) throw new Error('useSesion debe usarse dentro de <ProveedorSesion>')
  return valor
}

// Ruta inicial de cada rol después de iniciar sesión
export function rutaInicial(rol: api.NombreRol): string {
  return { administrador: '/admin', hospital: '/hospital', donante: '/donante' }[rol]
}
