import { queryOptions, skipToken } from '@tanstack/react-query'
import { obtenerDonantesCompatiblesHospital, type SolicitudHospital } from './api'

export function claveSolicitudesHospital(usuarioId?: number) {
  return ['hospital', 'solicitudes', usuarioId] as const
}

export function solicitudVigente(solicitud: SolicitudHospital, consultadaEn: number): boolean {
  return solicitud.estado === 'abierta' && Date.parse(solicitud.fecha_limite) > consultadaEn
}

export function solicitudUrgente(solicitud: SolicitudHospital): boolean {
  return solicitud.prioridad === 'alta' || solicitud.prioridad === 'critica'
}

export function consultaDonantesCompatiblesHospital(usuarioId?: number, solicitud?: SolicitudHospital) {
  const solicitudId = solicitud?.id
  return queryOptions({
    queryKey: ['hospital', 'donantes-compatibles', usuarioId, solicitudId, solicitud?.tipo_sangre.id],
    queryFn: solicitudId === undefined ? skipToken : ({ signal }) => obtenerDonantesCompatiblesHospital(solicitudId, signal),
  })
}
