import type { FilaHistorial } from '../../compartido/maqueta'
import { diaBolivia, fechaCorta, fechaHora, hora } from '../../compartido/utilidades'
import type { Donacion, PerfilDonante } from './api'
import type { CitaDonante, Prioridad, SolicitudParaDonante } from './apiPortal'

// Módulo 2: Donantes (Maya)
// Funciones pequeñas que convierten los datos de la API en lo que muestran las pantallas.

// ---------- Distancia ----------

// Distancia en km entre dos puntos del mapa (fórmula de Haversine: la Tierra como esfera de 6371 km)
export function distanciaKm(lat1: number, lng1: number, lat2: number, lng2: number): number {
  const radianes = (grados: number) => (grados * Math.PI) / 180
  const dLat = radianes(lat2 - lat1)
  const dLng = radianes(lng2 - lng1)
  const a = Math.sin(dLat / 2) ** 2 + Math.cos(radianes(lat1)) * Math.cos(radianes(lat2)) * Math.sin(dLng / 2) ** 2
  return 6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a))
}

// Distancia del donante a un hospital; null si a alguno le falta la ubicación
export function distanciaAlHospital(
  perfil: PerfilDonante | undefined,
  hospital: { latitud?: string | null; longitud?: string | null } | undefined,
): number | null {
  if (!perfil || perfil.latitud === null || perfil.longitud === null || !hospital?.latitud || !hospital.longitud) return null
  return distanciaKm(perfil.latitud, perfil.longitud, Number(hospital.latitud), Number(hospital.longitud))
}

export function textoDistancia(km: number | null): string | null {
  if (km === null) return null
  return `${km.toFixed(1)} km`
}

// ---------- Solicitudes ----------

const ordenPrioridad: Record<Prioridad, number> = { critica: 0, alta: 1, media: 2, baja: 3 }

export const esUrgente = (solicitud: SolicitudParaDonante) => solicitud.prioridad === 'critica' || solicitud.prioridad === 'alta'

export const unidadesQueFaltan = (solicitud: SolicitudParaDonante) =>
  Math.max(0, solicitud.unidades_requeridas - solicitud.unidades_confirmadas)

// La más importante primero: por prioridad y, si empatan, la que vence antes
export function ordenarPorPrioridad(solicitudes: SolicitudParaDonante[]): SolicitudParaDonante[] {
  return [...solicitudes].sort(
    (a, b) => ordenPrioridad[a.prioridad] - ordenPrioridad[b.prioridad] || a.fecha_limite.localeCompare(b.fecha_limite),
  )
}

// ---------- Citas ----------

export const CITA_ACTIVA = ['pendiente', 'confirmada']

export function tieneCitaAgendada(citas: CitaDonante[] | undefined): boolean {
  return citas?.some(({ estado }) => CITA_ACTIVA.includes(estado)) ?? false
}

// La próxima cita es la primera pendiente o confirmada que todavía no pasó
export function proximaCita(citas: CitaDonante[]): CitaDonante | null {
  const ahora = Date.now()
  return (
    [...citas]
      .filter((c) => CITA_ACTIVA.includes(c.estado) && new Date(c.fecha_hora).getTime() > ahora)
      .sort((a, b) => a.fecha_hora.localeCompare(b.fecha_hora))[0] ?? null
  )
}

// "Hoy, 16:30", "Mañana, 09:00" o "05 dic 2026, 09:00" (hora de Bolivia)
export function cuandoEs(fecha: string): string {
  const dia = diaBolivia(fecha)
  if (dia === diaBolivia()) return `Hoy, ${hora(fecha)}`
  if (dia === diaBolivia(new Date(Date.now() + 86_400_000))) return `Mañana, ${hora(fecha)}`
  return fechaHora(fecha)
}

export function hospitalDeCita(cita: CitaDonante): string {
  return cita.solicitud?.hospital?.razon_social ?? cita.campana?.hospital.razon_social ?? 'Hospital'
}

// Dónde hay que ir: el lugar de la campaña o la dirección del hospital
export function lugarDeCita(cita: CitaDonante): string {
  const lugar = cita.campana ? `${cita.campana.nombre} · ${cita.campana.lugar}` : (cita.solicitud?.hospital?.direccion ?? '')
  return cita.turno ? `${lugar} · Turno #${cita.turno}` : lugar
}

// Punto exacto que el hospital marcó en el mapa: el de la campaña o el del hospital (null si no marcó nada)
function puntoDeCita(cita: CitaDonante): { latitud: number; longitud: number } | null {
  const punto = cita.campana ?? cita.solicitud?.hospital
  if (!punto?.latitud || !punto.longitud) return null
  return { latitud: Number(punto.latitud), longitud: Number(punto.longitud) }
}

// Enlace de Google Maps para "Ver ruta". Si el hospital marcó el lugar en el mapa, abre la ruta
// directo a ese punto; si no, busca la dirección escrita en Cochabamba (como antes).
export function enlaceRuta(cita: CitaDonante): string {
  const punto = puntoDeCita(cita)
  if (punto) return `https://www.google.com/maps/dir/?api=1&destination=${punto.latitud},${punto.longitud}`

  const destino = cita.campana ? cita.campana.lugar : `${hospitalDeCita(cita)}, ${cita.solicitud?.hospital?.direccion ?? ''}`
  return `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${destino}, Cochabamba`)}`
}

export function estadoCita(cita: CitaDonante): { texto: string; tono: 'exito' | 'info' | 'aviso' | 'neutro' | 'urgente' } {
  if (cita.donacion && cita.donacion.estado === 'valida') return { texto: 'Donó', tono: 'exito' }
  switch (cita.estado) {
    case 'asistio':
      return { texto: 'Asistió', tono: 'info' }
    case 'no_asistio':
      return { texto: 'No asistió', tono: 'neutro' }
    case 'cancelada':
      return { texto: 'Cancelada', tono: 'neutro' }
    case 'pendiente':
      return { texto: 'Pendiente', tono: 'aviso' }
    default:
      return { texto: 'Confirmada', tono: 'exito' }
  }
}

// ---------- Historial ----------

// Convierte una donación de la API en una fila de la tabla del diseño.
export function filaHistorial(donacion: Donacion): FilaHistorial {
  return {
    fecha: fechaCorta(donacion.fecha_donacion),
    hospital: donacion.hospital ?? 'Hospital',
    servicio: donacion.estado === 'anulada' ? `Anulada · ${donacion.origen ?? ''}` : (donacion.origen ?? ''),
    tipo: donacion.tipo === 'plaquetas' ? 'Plaquetas' : 'Sangre total',
    cantidad: `${donacion.volumen_ml} ml`,
    atendio: donacion.atendido_por ?? '—',
    // Las donaciones anuladas no tienen certificado
    conCertificado: donacion.estado === 'valida',
  }
}

export function textoMl(ml: number): string {
  return `${ml.toLocaleString('es-BO')} ml`
}

// ---------- Perfil ----------

// "Sofía Vargas Coca" → "S. Vargas C." (como en el carnet del diseño)
export function nombreCarnet(perfil: PerfilDonante): string {
  const [primerApellido, segundoApellido] = perfil.apellidos.split(' ').filter(Boolean)
  return [`${perfil.nombre[0]}.`, primerApellido, segundoApellido ? `${segundoApellido[0]}.` : ''].filter(Boolean).join(' ')
}

// "O-" → "O Rh(−) · Universal"
export function textoGrupo(codigo: string): string {
  const grupo = codigo.replace(/[+-]/, '')
  const signo = codigo.endsWith('-') ? '−' : '+'
  const extra = codigo === 'O-' ? ' · Universal' : codigo === 'AB+' ? ' · Receptor universal' : ''
  return `${grupo} Rh(${signo})${extra}`
}

// Días desde una fecha "AAAA-MM-DD" hasta hoy
export function diasDesde(fecha: string): number {
  const [anio, mes, dia] = fecha.slice(0, 10).split('-').map(Number)
  const hoy = new Date()
  const inicioHoy = Date.UTC(hoy.getFullYear(), hoy.getMonth(), hoy.getDate())
  return Math.round((inicioHoy - Date.UTC(anio, mes - 1, dia)) / 86_400_000)
}

// Fecha "AAAA-MM-DD" sin cambiar de zona → "20 ene 2027"
export function fechaSinHora(fecha: string): string {
  const [anio, mes, dia] = fecha.slice(0, 10).split('-').map(Number)
  return new Date(anio, mes - 1, dia).toLocaleDateString('es-BO', { day: '2-digit', month: 'short', year: 'numeric' })
}
