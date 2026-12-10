import clienteApi from '../../api/cliente'
import type { Indicadores } from '../administrador/api'

// Portal del hospital: tipos de datos y llamadas que usa el Resumen.
// Los integrantes del rol hospital pueden agregar aquí las demás llamadas.

interface PerfilHospital {
  id: number
  latitud: string
  longitud: string
  whatsapp: string | null
}

export const prioridadesSolicitud = { baja: 'Baja', media: 'Media', alta: 'Alta', critica: 'Crítica' } as const

export type Prioridad = keyof typeof prioridadesSolicitud

export interface SolicitudHospital {
  id: number
  unidades_requeridas: number
  unidades_confirmadas: number
  prioridad: Prioridad
  motivo: string | null
  fecha_limite: string
  estado: 'abierta' | 'cubierta' | 'cerrada' | 'cancelada'
  created_at: string
  tipo_sangre: { id: number; codigo: string }
}

export interface DatosSolicitudHospital {
  tipo_sangre_id: number
  unidades_requeridas: number
  prioridad: Prioridad
  motivo: string | null
  fecha_limite: string
}

export interface DonanteCompatibleHospital {
  id: number
  tipo_sangre: string
  latitud: number | null
  longitud: number | null
  distancia_km: number | null
}

export interface EmparejamientoHospital {
  hospital: { id: number; latitud: number; longitud: number }
  donantes: DonanteCompatibleHospital[]
}

export interface CitaHospital {
  id: number
  fecha_hora: string
  estado: 'pendiente' | 'confirmada' | 'asistio' | 'no_asistio' | 'cancelada'
  donante: { apellidos: string; usuario: { nombre: string }; tipo_sangre: { codigo: string } }
  donante_id: number
  // Unión de lo que usan Mati (Resumen) y Mollo (Citas y donaciones)
  solicitud: { id: number; motivo: string | null; tipo_sangre: { codigo: string }; hospital?: { razon_social: string } } | null
  campana: { id: number; nombre: string; lugar: string; hospital?: { razon_social: string } } | null
  donacion: { id: number; fecha_donacion: string; volumen_ml: number; estado: 'valida' | 'anulada' } | null
}

// ---------- Mati: perfil del hospital (Resumen, Solicitudes y Donantes) ----------

export async function obtenerPerfilHospital(): Promise<PerfilHospital> {
  const respuesta = await clienteApi.get<{ perfil: PerfilHospital }>('/hospital/perfil')
  return respuesta.data.perfil
}

// ---------- Mollo: citas, donaciones y campañas ----------

export type EstadoAsistencia = 'asistio' | 'no_asistio'

export interface DonacionHospital {
  id: number
  cita_id: number
  donante_id: number
  fecha_donacion: string
  volumen_ml: number
  estado: 'valida' | 'anulada'
  donante: { usuario: { nombre: string }; tipo_sangre: { codigo: string } }
}

export interface CampanaHospital {
  id: number
  nombre: string
  descripcion: string | null
  lugar: string
  latitud: string | null
  longitud: string | null
  fecha: string
  hora_inicio: string
  hora_fin: string
  cupos: number
  cupos_ocupados: number
  cupos_disponibles: number
  estado: 'programada' | 'en_curso' | 'finalizada' | 'cancelada'
  inicio_utc: string
  fin_utc: string
}

export interface DatosCampana {
  nombre: string
  descripcion?: string | null
  lugar: string
  latitud?: number | null
  longitud?: number | null
  fecha: string
  hora_inicio: string
  hora_fin: string
  cupos: number
  estado?: CampanaHospital['estado']
}

export async function obtenerIndicadoresHospital(): Promise<Indicadores> {
  const respuesta = await clienteApi.get<{ indicadores: Indicadores }>('/hospital/indicadores')
  return respuesta.data.indicadores
}

export async function obtenerSolicitudesHospital(): Promise<SolicitudHospital[]> {
  const respuesta = await clienteApi.get<{ solicitudes: SolicitudHospital[] }>('/hospital/solicitudes')
  return respuesta.data.solicitudes
}

export async function publicarSolicitudHospital(datos: DatosSolicitudHospital): Promise<number> {
  const respuesta = await clienteApi.post<{ notificaciones_creadas: number }>('/hospital/solicitudes', datos)
  return respuesta.data.notificaciones_creadas
}

export async function actualizarSolicitudHospital(id: number, datos: Partial<DatosSolicitudHospital>): Promise<void> {
  await clienteApi.put(`/hospital/solicitudes/${id}`, datos)
}

export async function cancelarSolicitudHospital(id: number): Promise<void> {
  await clienteApi.delete(`/hospital/solicitudes/${id}`)
}

export async function obtenerDonantesCompatiblesHospital(id: number, signal?: AbortSignal): Promise<EmparejamientoHospital> {
  const respuesta = await clienteApi.get<EmparejamientoHospital>(`/hospital/solicitudes/${id}/donantes-compatibles`, { signal })
  return respuesta.data
}

export async function obtenerCitasHospital(): Promise<CitaHospital[]> {
  const respuesta = await clienteApi.get<{ citas: CitaHospital[] }>('/hospital/citas')
  return respuesta.data.citas
}

export async function marcarAsistenciaHospital(id: number, estado: EstadoAsistencia): Promise<void> {
  await clienteApi.patch(`/hospital/citas/${id}/asistencia`, { estado })
}

export async function registrarDonacionHospital(id: number, volumen_ml = 450): Promise<void> {
  await clienteApi.post(`/hospital/citas/${id}/donacion`, { volumen_ml })
}

export async function obtenerDonacionesHospital(): Promise<DonacionHospital[]> {
  const respuesta = await clienteApi.get('/hospital/donaciones')
  return respuesta.data.donaciones
}

export async function obtenerCampanasHospital(): Promise<CampanaHospital[]> {
  const respuesta = await clienteApi.get('/hospital/campanas')
  return respuesta.data.campanas
}

export async function crearCampanaHospital(datos: DatosCampana): Promise<CampanaHospital> {
  const respuesta = await clienteApi.post('/hospital/campanas', datos)
  return respuesta.data.campana
}

export async function actualizarCampanaHospital(id: number, datos: Partial<DatosCampana>): Promise<CampanaHospital> {
  const respuesta = await clienteApi.patch(`/hospital/campanas/${id}`, datos)
  return respuesta.data.campana
}

export async function cancelarCampanaHospital(id: number): Promise<CampanaHospital> {
  const respuesta = await clienteApi.delete(`/hospital/campanas/${id}`)
  return respuesta.data.campana
}
