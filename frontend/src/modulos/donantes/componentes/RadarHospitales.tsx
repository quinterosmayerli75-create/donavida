import { useState } from 'react'
import { Tooltip } from 'react-leaflet'
import { IconBuildingHospital, IconHeartHandshake, IconRadar } from '@tabler/icons-react'
import { MapaRadar, MarcadorRadar } from '../../../compartido/MapaRadar'
import { Cuadro } from '../../../compartido/maqueta'
import { Boton, Etiqueta, GrupoSangre, Tarjeta } from '../../../compartido/ui'
import type { PerfilDonante } from '../api'
import type { HospitalResumido, SolicitudParaDonante } from '../apiPortal'
import { distanciaKm, esUrgente, ordenarPorPrioridad, unidadesQueFaltan } from '../logica'

// Módulo 2: Donantes (Maya)
// Radar de hospitales: mapa real con el donante en el centro, anillos de distancia,
// un barrido animado y los hospitales que necesitan su sangre (GET /donante/solicitudes).
// Al tocar un hospital (en el mapa o en la lista) se resalta y se puede aceptar su solicitud.

const CENTRO_COCHABAMBA: [number, number] = [-17.3935, -66.157]
const LIMITE_KM = 50 // más lejos que esto no se dibuja

interface HospitalEnRadar {
  hospital: HospitalResumido
  posicion: [number, number]
  km: number
  solicitudes: SolicitudParaDonante[] // la más importante primero
  urgente: boolean
}

function RadarHospitales({
  perfil,
  solicitudes,
  bloqueada,
  alAceptar,
}: {
  perfil: PerfilDonante
  solicitudes: SolicitudParaDonante[]
  bloqueada: boolean
  alAceptar: (solicitud: SolicitudParaDonante) => void
}) {
  const [elegido, setElegido] = useState<number | null>(null)

  const conUbicacion = perfil.latitud !== null && perfil.longitud !== null
  const centro: [number, number] = conUbicacion ? [perfil.latitud!, perfil.longitud!] : CENTRO_COCHABAMBA

  // Agrupa las solicitudes por hospital y calcula la distancia de cada hospital al donante
  const hospitales = (() => {
    const porHospital = new Map<number, HospitalEnRadar>()
    for (const solicitud of ordenarPorPrioridad(solicitudes)) {
      const { hospital } = solicitud
      if (!hospital.latitud || !hospital.longitud) continue
      const posicion: [number, number] = [Number(hospital.latitud), Number(hospital.longitud)]
      const existente = porHospital.get(hospital.id)
      if (existente) {
        existente.solicitudes.push(solicitud)
        existente.urgente ||= esUrgente(solicitud)
      } else {
        porHospital.set(hospital.id, {
          hospital,
          posicion,
          km: distanciaKm(centro[0], centro[1], posicion[0], posicion[1]),
          solicitudes: [solicitud],
          urgente: esUrgente(solicitud),
        })
      }
    }
    return [...porHospital.values()].filter((h) => h.km <= LIMITE_KM).sort((a, b) => Number(b.urgente) - Number(a.urgente) || a.km - b.km)
  })()

  // El mapa se encuadra para que entren la distancia máxima del donante y todos los hospitales
  const alcance = Math.max(perfil.distancia_maxima_km, ...hospitales.map((h) => h.km), 3)
  const anillos = [...new Set([2, 5, perfil.distancia_maxima_km])].filter((km) => km <= alcance).sort((a, b) => a - b)
  const urgentes = hospitales.filter((h) => h.urgente).length

  return (
    <Tarjeta
      titulo="Radar de hospitales"
      subtitulo={conUbicacion ? 'Hospitales que necesitan tu sangre cerca de ti' : 'Marca tu ubicación en Mi perfil para ver distancias reales'}
      icono={IconRadar}
      extra={
        <Etiqueta tono="exito">
          <span className="relative flex h-1.5 w-1.5">
            <span className="absolute h-full w-full animate-ping rounded-full bg-exito opacity-75" />
          </span>
          En vivo
        </Etiqueta>
      }
    >
      <div className="grid grid-cols-1 gap-4 lg:grid-cols-[1.6fr_1fr]">
        <MapaRadar centro={centro} alcanceKm={alcance} anillos={anillos} leyenda={[
          { texto: 'Urgente', tono: 'marca' }, { texto: 'Normal', tono: 'exito' }, { texto: 'Tú', tono: 'info' },
        ]}>
          <MarcadorRadar position={centro} texto="Tú" tono="info" pulso interactive={false} keyboard={false} />
          {hospitales.map((h) => (
            <MarcadorRadar
              key={h.hospital.id}
              position={h.posicion}
              texto={[...new Set(h.solicitudes.map((s) => s.tipo_sangre.codigo))].join(' ').replaceAll('-', '−')}
              tono={h.urgente ? 'marca' : 'exito'}
              pulso={h.urgente}
              destacado={elegido === h.hospital.id}
              title={h.hospital.razon_social}
              zIndexOffset={elegido === h.hospital.id ? 1000 : h.urgente ? 500 : 0}
              eventHandlers={{ click: () => setElegido(h.hospital.id) }}
            >
              <Tooltip direction="top" offset={[0, -20]}>{h.hospital.razon_social}</Tooltip>
            </MarcadorRadar>
          ))}
        </MapaRadar>

        {/* Lista de hospitales del radar */}
        <div className="flex h-[340px] flex-col">
          <div className="mb-3 flex items-baseline gap-2">
            <b className="text-3xl">{hospitales.length}</b>
            <span className="text-[13px] text-texto-suave">
              {hospitales.length === 1 ? 'hospital necesita' : 'hospitales necesitan'} tu sangre
              {urgentes > 0 && <b className="text-marca"> · {urgentes} urgente{urgentes > 1 ? 's' : ''}</b>}
            </span>
          </div>

          {hospitales.length === 0 ? (
            <div className="grid flex-1 place-items-center rounded-2xl bg-fondo p-6 text-center">
              <div>
                <IconHeartHandshake size={28} className="mx-auto text-texto-suave" />
                <p className="mt-2 font-semibold">Todo tranquilo por ahora</p>
                <p className="mt-1 text-xs text-texto-suave">Te avisaremos cuando un hospital necesite tu grupo.</p>
              </div>
            </div>
          ) : (
            <div className="-mr-1 flex-1 space-y-2 overflow-y-auto pr-1">
              {hospitales.map((h) => {
                const principal = h.solicitudes[0]
                const activo = elegido === h.hospital.id
                return (
                  <div
                    key={h.hospital.id}
                    onClick={() => setElegido(h.hospital.id)}
                    className={`cursor-pointer rounded-2xl border p-3 transition ${activo ? 'border-marca bg-marca-suave' : 'border-borde bg-white hover:bg-fondo'}`}
                  >
                    <div className="flex items-center gap-3">
                      <Cuadro tono={h.urgente ? 'solido' : 'neutro'} className="h-9 w-9">
                        <IconBuildingHospital size={18} />
                      </Cuadro>
                      <div className="min-w-0 flex-1">
                        <b className="block truncate text-[13px]">{h.hospital.razon_social}</b>
                        <small className="text-xs text-texto-suave">
                          {conUbicacion ? `${h.km.toFixed(1)} km · ` : ''}
                          {unidadesQueFaltan(principal)} {unidadesQueFaltan(principal) === 1 ? 'unidad' : 'unidades'}
                          {h.solicitudes.length > 1 ? ` · ${h.solicitudes.length} pedidos` : ''}
                        </small>
                      </div>
                      <GrupoSangre codigo={principal.tipo_sangre.codigo} tamano="sm" />
                    </div>
                    {activo && (
                      <div className="mt-3 flex items-center justify-between gap-2">
                        {h.urgente ? <Etiqueta tono="urgente">Urgente</Etiqueta> : <Etiqueta>Normal</Etiqueta>}
                        <Boton
                          variante="principal"
                          pequeno
                          disabled={bloqueada}
                          onClick={(e) => {
                            e.stopPropagation()
                            alAceptar(principal)
                          }}
                        >
                          <IconHeartHandshake size={14} />
                          Aceptar
                        </Boton>
                      </div>
                    )}
                  </div>
                )
              })}
            </div>
          )}
        </div>
      </div>
    </Tarjeta>
  )
}

export default RadarHospitales
