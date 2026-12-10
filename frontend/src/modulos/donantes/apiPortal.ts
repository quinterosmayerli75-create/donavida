import clienteApi from '../../api/cliente'

// Portal del donante: solicitudes, citas y campañas (rutas del módulo 4, de Mollo).

export interface HospitalResumido {
  id: number
  razon_social: string
  direccion?: string
  latitud?: string | null
  longitud?: string | null
  whatsapp?: string | null
}

export type Prioridad = 'baja' | 'media' | 'alta' | 'critica'

export interface SolicitudParaDonante {
  id: number
  unidades_requeridas: number
  unidades_confirmadas: number
  prioridad: Prioridad
  motivo: string | null
  fecha_limite: string
  tipo_sangre: { codigo: string }
  hospital: HospitalResumido
}

export type EstadoCita = 'pendiente' | 'confirmada' | 'asistio' | 'no_asistio' | 'cancelada'

export interface CitaDonante {
  id: number
  fecha_hora: string
  estado: EstadoCita
  // Turno del día en ese lugar (solo en citas pendientes o confirmadas)
  turno: number | null
  solicitud: { id: number; fecha_limite: string; tipo_sangre?: { codigo: string }; hospital?: HospitalResumido } | null
  campana: {
    id: number
    nombre: string
    lugar: string
    // Punto que el hospital marcó en el mapa para la campaña (puede faltar)
    latitud?: string | null
    longitud?: string | null
    fecha: string
    hora_inicio: string
    hora_fin: string
    hospital: HospitalResumido
  } | null
  donacion: { id: number; volumen_ml: number; estado: 'valida' | 'anulada' } | null
}

export interface CampanaParaDonante {
  id: number
  nombre: string
  lugar: string
  fecha: string
  cupos: number
  cupos_ocupados: number
  cupos_disponibles: number
  inicio_utc: string
  fin_utc: string
  hospital: HospitalResumido
}

// "Puntos de donación cerca": campañas próximas con su distancia (null si falta la ubicación)
export interface PuntoCercano extends CampanaParaDonante {
  distancia_km: number | null
}

export interface PuntosCercanos {
  distancia_maxima_km: number
  tiene_ubicacion: boolean
  puntos: PuntoCercano[]
}

// Para reservar: una solicitud O una campaña, y el horario elegido (ISO en UTC)
export interface DatosReserva {
  solicitud_id?: number
  campana_id?: number
  fecha_hora: string
}

export async function obtenerSolicitudesDonante(): Promise<SolicitudParaDonante[]> {
  const respuesta = await clienteApi.get('/donante/solicitudes')
  return respuesta.data.solicitudes
}

export async function obtenerCitasDonante(): Promise<CitaDonante[]> {
  const respuesta = await clienteApi.get('/donante/citas')
  return respuesta.data.citas
}

export async function obtenerCampanasDonante(): Promise<CampanaParaDonante[]> {
  const respuesta = await clienteApi.get('/donante/campanas')
  return respuesta.data.campanas
}

export async function reservarCita(datos: DatosReserva): Promise<CitaDonante> {
  const respuesta = await clienteApi.post('/donante/citas', datos)
  return respuesta.data.cita
}

export async function cancelarCita(id: number): Promise<CitaDonante> {
  const respuesta = await clienteApi.patch(`/donante/citas/${id}/cancelar`)
  return respuesta.data.cita
}

export async function obtenerPuntosCercanos(): Promise<PuntosCercanos> {
  const respuesta = await clienteApi.get<PuntosCercanos>('/donante/puntos-cercanos')
  return respuesta.data
}
