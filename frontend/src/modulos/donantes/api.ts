import clienteApi from '../../api/cliente'

// Módulo 2: Donantes (Maya)
// Tipos de datos y llamadas a las rutas del donante: perfil, ¿puedo donar? e historial.
// (Las de solicitudes, citas y campañas están en ./apiPortal.ts)

export interface PerfilDonante {
  id: number
  nombre: string
  apellidos: string
  email: string
  telefono: string
  ci: string
  fecha_nacimiento: string
  edad: number
  sexo: 'F' | 'M'
  peso_kg: number | null
  tipo_sangre: { id: number; codigo: string }
  direccion: string | null
  zona: string | null
  latitud: number | null
  longitud: number | null
  disponible: boolean
  distancia_maxima_km: number
  avisos_correo: boolean
  fecha_ultima_donacion: string | null
  puede_donar_hoy: boolean
}

// Campos que se pueden enviar al editar (todos opcionales: solo cambia lo que se envía)
export interface CambiosPerfil {
  nombre?: string
  apellidos?: string
  telefono?: string
  fecha_nacimiento?: string
  sexo?: 'F' | 'M'
  peso_kg?: number | null
  direccion?: string | null
  zona?: string | null
  latitud?: number
  longitud?: number
  disponible?: boolean
  distancia_maxima_km?: number
  avisos_correo?: boolean
}

export interface EstadoPuedoDonar {
  puede_donar: boolean
  fecha_ultima_donacion: string | null
  proxima_fecha_para_donar: string | null
  dias_restantes: number
  meses_entre_donaciones: number
  mensaje: string
}

export interface Insignia {
  nivel: number
  titulo: string
  nombre: string | null
  donaciones_validas: number
  siguiente_nivel_en: number | null
}

export interface Donacion {
  id: number
  fecha_donacion: string
  tipo: 'sangre_total' | 'plaquetas'
  volumen_ml: number
  atendido_por: string | null
  estado: 'valida' | 'anulada'
  observaciones: string | null
  origen: string | null
  hospital: string | null
}

export interface Historial {
  insignia: Insignia
  total_donaciones: number
  total_ml: number
  donaciones: Donacion[]
}

export interface TipoSangre {
  id: number
  codigo: string
}

export async function obtenerPerfil(): Promise<PerfilDonante> {
  const respuesta = await clienteApi.get<{ perfil: PerfilDonante }>('/donante/perfil')
  return respuesta.data.perfil
}

export async function actualizarPerfil(cambios: CambiosPerfil): Promise<PerfilDonante> {
  const respuesta = await clienteApi.put<{ perfil: PerfilDonante }>('/donante/perfil', cambios)
  return respuesta.data.perfil
}

export async function consultarPuedoDonar(): Promise<EstadoPuedoDonar> {
  const respuesta = await clienteApi.get<EstadoPuedoDonar>('/donante/puedo-donar')
  return respuesta.data
}

export async function obtenerHistorial(): Promise<Historial> {
  const respuesta = await clienteApi.get<Historial>('/donante/historial')
  return respuesta.data
}

export async function obtenerTiposSangre(): Promise<TipoSangre[]> {
  const respuesta = await clienteApi.get<TipoSangre[]>('/tipos-sangre')
  return respuesta.data
}

// Descarga el certificado PDF de una donación.
// Se pide con axios (y no con un enlace normal) porque la ruta necesita el token del donante.
export async function descargarCertificado(idDonacion: number): Promise<void> {
  const respuesta = await clienteApi.get(`/donante/donaciones/${idDonacion}/certificado`, { responseType: 'blob' })
  const url = URL.createObjectURL(respuesta.data)
  const enlace = document.createElement('a')
  enlace.href = url
  enlace.download = `certificado-donacion-${idDonacion}.pdf`
  enlace.click()
  URL.revokeObjectURL(url)
}
