import type { PuntoRadar } from '../../compartido/maqueta'
import type { DonanteCompatibleHospital, EmparejamientoHospital } from './api'

const radianesPorGrado = Math.PI / 180
export type RadioDonantes = '5' | '10' | 'todos'

export const radiosDonantes: [RadioDonantes, string][] = [
  ['5', '≤ 5 km'],
  ['10', '≤ 10 km'],
  ['todos', 'Todos'],
]

export function filtrarDonantesPorRadio(donantes: DonanteCompatibleHospital[], radio: RadioDonantes): DonanteCompatibleHospital[] {
  if (radio === 'todos') return donantes

  const limite = Number(radio)
  return donantes.filter(({ distancia_km }) => distancia_km !== null && distancia_km <= limite)
}

// Cada tramo respeta los anillos de 2, 5 y 10 km de RadarDonantes.
function radioEnRadar(distancia: number): number {
  if (distancia <= 2) return (distancia / 2) * 36
  if (distancia <= 5) return 36 + ((distancia - 2) / 3) * 36
  return 72 + ((distancia - 5) / 5) * 38
}

export function puntosRadarHospital(
  hospital: EmparejamientoHospital['hospital'],
  donantes: DonanteCompatibleHospital[],
  urgente = false,
): PuntoRadar[] {
  const latitudHospital = hospital.latitud * radianesPorGrado

  return donantes.flatMap((donante) => {
    const { latitud, longitud, distancia_km: distancia } = donante
    if (latitud === null || longitud === null || distancia === null || distancia > 10) return []

    const latitudDonante = latitud * radianesPorGrado
    const diferenciaLongitud = (longitud - hospital.longitud) * radianesPorGrado
    const este = Math.sin(diferenciaLongitud) * Math.cos(latitudDonante)
    const norte = Math.cos(latitudHospital) * Math.sin(latitudDonante)
      - Math.sin(latitudHospital) * Math.cos(latitudDonante) * Math.cos(diferenciaLongitud)
    const rumbo = Math.atan2(este, norte)
    const radio = radioEnRadar(distancia)

    return [{
      grupo: donante.tipo_sangre,
      urgente,
      x: 200 + radio * Math.sin(rumbo),
      y: 130 - radio * Math.cos(rumbo),
    }]
  })
}
