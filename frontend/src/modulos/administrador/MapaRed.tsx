import { useQuery } from '@tanstack/react-query'
import { CircleMarker, MapContainer, TileLayer, Tooltip } from 'react-leaflet'
import { IconAlertTriangle, IconCircleCheck, IconMap2 } from '@tabler/icons-react'
import { Cargando, Etiqueta, MensajeError, Tarjeta } from '../../compartido/ui'
import { mensajeDeError } from '../../compartido/utilidades'
import { obtenerMapaRed } from './api'

const CENTRO_COCHABAMBA: [number, number] = [-17.3895, -66.1568]

// Módulo 1 (Mayerli): mapa de la red para el administrador.
// Rojo = hospitales que piden sangre (más grande = más unidades faltan).
// Azul = sectores de ~1 km con donantes disponibles (más grande = más donantes).
function MapaRed() {
  const consulta = useQuery({ queryKey: ['admin', 'mapa'], queryFn: obtenerMapaRed })

  if (consulta.isLoading) return <Cargando />
  if (consulta.isError || !consulta.data) return <MensajeError>{mensajeDeError(consulta.error)}</MensajeError>

  const { hospitales, sectores_donantes: sectores, cobertura } = consulta.data

  return (
    <div className="grid grid-cols-1 gap-[18px] lg:grid-cols-[1.3fr_1fr]">
      <Tarjeta titulo="Mapa de la red" subtitulo="Dónde se pide sangre y dónde hay donantes" icono={IconMap2}>
        <div className="h-80 overflow-hidden rounded-xl">
          <MapContainer center={CENTRO_COCHABAMBA} zoom={13} className="h-full w-full">
            <TileLayer attribution="&copy; OpenStreetMap" url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png" />
            {sectores.map((sector) => (
              <CircleMarker
                key={`${sector.latitud},${sector.longitud}`}
                center={[sector.latitud, sector.longitud]}
                radius={8 + sector.donantes * 4}
                pathOptions={{ color: '#2563eb', fillColor: '#2563eb', fillOpacity: 0.25, weight: 1 }}
              >
                <Tooltip>
                  {sector.donantes} {sector.donantes === 1 ? 'donante disponible' : 'donantes disponibles'} · {sector.pueden_donar_hoy} pueden donar hoy
                </Tooltip>
              </CircleMarker>
            ))}
            {hospitales.map((hospital) => (
              <CircleMarker
                key={hospital.id}
                center={[hospital.latitud, hospital.longitud]}
                radius={7 + hospital.unidades_faltantes * 2}
                pathOptions={{
                  color: '#e11d48',
                  fillColor: '#e11d48',
                  fillOpacity: hospital.solicitudes_abiertas > 0 ? 0.55 : 0.15,
                  weight: 2,
                }}
              >
                <Tooltip>
                  <b>{hospital.razon_social}</b>
                  <br />
                  {hospital.solicitudes_abiertas > 0
                    ? `${hospital.solicitudes_abiertas} solicitudes · faltan ${hospital.unidades_faltantes} unidades`
                    : 'Sin solicitudes abiertas'}
                </Tooltip>
              </CircleMarker>
            ))}
          </MapContainer>
        </div>
        <div className="mt-3 flex gap-4 text-xs text-texto-suave">
          <span className="flex items-center gap-1.5">
            <span className="h-3 w-3 rounded-full bg-marca" /> Hospitales que piden sangre
          </span>
          <span className="flex items-center gap-1.5">
            <span className="h-3 w-3 rounded-full bg-[#2563eb]/40" /> Donantes disponibles
          </span>
        </div>
      </Tarjeta>

      <Tarjeta titulo="¿Dónde hacer una campaña?" subtitulo="Donantes que reciben el aviso vs. unidades que faltan" icono={IconAlertTriangle}>
        {cobertura.length === 0 && <p className="text-[13px] text-texto-suave">No hay solicitudes abiertas en la red.</p>}
        {cobertura.map((fila) => (
          <div key={fila.hospital} className="flex items-center gap-3 border-t border-borde py-3.5 first:border-t-0 first:pt-0">
            {fila.necesita_campana ? (
              <IconAlertTriangle size={20} className="flex-none text-marca" />
            ) : (
              <IconCircleCheck size={20} className="flex-none text-exito" />
            )}
            <div className="min-w-0 flex-1">
              <b className="block text-[13px]">{fila.hospital}</b>
              <small className="text-xs text-texto-suave">
                {fila.zona ?? 'Sin zona'} · {fila.grupos.map((g) => g.replace('-', '−')).join(', ')} · faltan {fila.unidades_faltantes} unidades
              </small>
            </div>
            <Etiqueta tono={fila.necesita_campana ? 'urgente' : 'exito'}>
              {fila.donantes_que_reciben_aviso} {fila.donantes_que_reciben_aviso === 1 ? 'donante' : 'donantes'}
            </Etiqueta>
          </div>
        ))}
        {cobertura.some((fila) => fila.necesita_campana) && (
          <p className="mt-3 rounded-xl bg-marca-suave px-3.5 py-3 text-[13px] text-marca-oscuro">
            Donde hay menos donantes que unidades faltantes conviene organizar una campaña.
          </p>
        )}
      </Tarjeta>
    </div>
  )
}

export default MapaRed
