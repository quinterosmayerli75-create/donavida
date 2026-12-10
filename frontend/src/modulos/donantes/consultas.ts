import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { isAxiosError } from 'axios'
import { actualizarPerfil, consultarPuedoDonar, obtenerHistorial, obtenerPerfil, obtenerTiposSangre, type CambiosPerfil } from './api'
import {
  cancelarCita,
  obtenerCampanasDonante,
  obtenerCitasDonante,
  obtenerPuntosCercanos,
  obtenerSolicitudesDonante,
  reservarCita,
  type DatosReserva,
} from './apiPortal'

// Módulo 2: Donantes (Maya)
// Consultas de React Query que usan varias pantallas del donante.
// Todas las claves empiezan con 'donante': así, al reservar o editar, se refresca todo el portal de una vez.

const claveCitasDonante = ['donante', 'citas'] as const

export const usePerfilDonante = () => useQuery({ queryKey: ['donante', 'perfil'], queryFn: obtenerPerfil })
export const usePuedoDonar = () => useQuery({ queryKey: ['donante', 'puedo-donar'], queryFn: consultarPuedoDonar })
export const useHistorialDonante = () => useQuery({ queryKey: ['donante', 'historial'], queryFn: obtenerHistorial })
// Se vuelve a consultar cada minuto: el radar de Inicio y la lista se mantienen al día solos
export const useSolicitudesDonante = () =>
  useQuery({ queryKey: ['donante', 'solicitudes'], queryFn: obtenerSolicitudesDonante, refetchInterval: 60_000 })
export const useCitasDonante = () => useQuery({ queryKey: claveCitasDonante, queryFn: obtenerCitasDonante })
export const useCampanasDonante = () => useQuery({ queryKey: ['donante', 'campanas'], queryFn: obtenerCampanasDonante })
export const usePuntosCercanos = () => useQuery({ queryKey: ['donante', 'puntos-cercanos'], queryFn: obtenerPuntosCercanos })
export const useTiposSangre = () => useQuery({ queryKey: ['tipos-sangre'], queryFn: obtenerTiposSangre, staleTime: Infinity })

// Motivo por el que el donante no puede agendar ahora (null si sí puede).
// Es solo para avisarle antes; el backend igual lo vuelve a revisar al reservar.
export function useBloqueoReserva(): string | null {
  const perfil = usePerfilDonante()
  const puedoDonar = usePuedoDonar()
  if (perfil.data && !perfil.data.disponible) return 'Activa "Disponible para donar" en Mi perfil para poder agendar.'
  if (puedoDonar.data && !puedoDonar.data.puede_donar) return puedoDonar.data.mensaje
  return null
}

export function useActualizarPerfil() {
  const clienteConsultas = useQueryClient()
  return useMutation({
    mutationFn: (cambios: CambiosPerfil) => actualizarPerfil(cambios),
    onSuccess: (perfil) => {
      clienteConsultas.setQueryData(['donante', 'perfil'], perfil)
      // El tipo de sangre o la disponibilidad cambian qué solicitudes ve y si puede donar
      clienteConsultas.invalidateQueries({ queryKey: ['donante'] })
    },
  })
}

export function useReservarCita() {
  const clienteConsultas = useQueryClient()
  return useMutation({
    mutationFn: (datos: DatosReserva) => reservarCita(datos),
    onSuccess: () => clienteConsultas.invalidateQueries({ queryKey: ['donante'] }),
    onError: (error) => {
      if (isAxiosError(error) && error.response?.status === 409) {
        return clienteConsultas.invalidateQueries({ queryKey: claveCitasDonante })
      }
    },
  })
}

export function useCancelarCita() {
  const clienteConsultas = useQueryClient()
  return useMutation({
    mutationFn: (id: number) => cancelarCita(id),
    onSuccess: () => clienteConsultas.invalidateQueries({ queryKey: ['donante'] }),
  })
}
