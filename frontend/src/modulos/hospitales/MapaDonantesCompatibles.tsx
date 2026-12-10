import type { LatLngTuple } from 'leaflet'
import { Popup } from 'react-leaflet'
import { MapaRadar, MarcadorRadar } from '../../compartido/MapaRadar'
import type { DonanteCompatibleHospital, EmparejamientoHospital } from './api'
import type { RadioDonantes } from './radar'

function MapaDonantesCompatibles({ hospital, nombreHospital, donantes, distancia }: {
  hospital: EmparejamientoHospital['hospital']
  nombreHospital: string
  donantes: DonanteCompatibleHospital[]
  distancia: RadioDonantes
}) {
  const centro: LatLngTuple = [hospital.latitud, hospital.longitud]
  const ubicados = donantes.flatMap(({ id, latitud, longitud, tipo_sangre, distancia_km }) => {
    if (latitud === null || longitud === null) return []

    const posicion: LatLngTuple = [latitud, longitud]
    return [{ id, posicion, grupo: tipo_sangre.replace('-', '−'), distanciaKm: distancia_km ?? 0 }]
  })
  const radioAnillos = distancia === 'todos' ? 10 : Number(distancia)
  const alcanceKm = ubicados.reduce((maximo, donante) => Math.max(maximo, donante.distanciaKm), ubicados.length > 0 ? 2 : radioAnillos)

  return (
    <MapaRadar
      centro={centro}
      alcanceKm={alcanceKm}
      anillos={[2, 5, 10].filter((km) => km <= radioAnillos)}
      leyenda={[{ texto: 'Hospital', tono: 'info' }, { texto: 'Donante compatible', tono: 'marca' }]}
      desplazable
      altura="h-80"
    >
      <MarcadorRadar position={centro} texto="+" tono="info" title={nombreHospital} pulso zIndexOffset={500}>
        <Popup>{nombreHospital}</Popup>
      </MarcadorRadar>
      {ubicados.map(({ id, posicion, grupo }) => {
        const titulo = `Donante compatible · ${grupo}`
        return (
          <MarcadorRadar key={id} position={posicion} texto={grupo} tono="marca" title={titulo}>
            <Popup>{titulo}</Popup>
          </MarcadorRadar>
        )
      })}
    </MapaRadar>
  )
}

export default MapaDonantesCompatibles
