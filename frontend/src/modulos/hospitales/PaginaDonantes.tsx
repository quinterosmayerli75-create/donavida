import { useMemo, useState } from 'react'
import { IconMap2, IconUsers } from '@tabler/icons-react'
import { useQuery } from '@tanstack/react-query'
import { useSearchParams } from 'react-router-dom'
import { GrupoTabla, Iniciales } from '../../compartido/maqueta'
import { Cargando, Etiqueta, Filtros, MensajeError, Selector, Tabla, Tarjeta, Vacio } from '../../compartido/ui'
import { fechaHora, mensajeDeError } from '../../compartido/utilidades'
import { useSesion } from '../autenticacion/sesion'
import { obtenerSolicitudesHospital } from './api'
import { filtrarDonantesPorRadio, radiosDonantes, type RadioDonantes } from './radar'
import { claveSolicitudesHospital, consultaDonantesCompatiblesHospital, solicitudVigente } from './solicitudes'
import MapaDonantesCompatibles from './MapaDonantesCompatibles'

const formatoDistancia = new Intl.NumberFormat('es-BO', { maximumFractionDigits: 3 })

function PaginaDonantes() {
  const { usuario } = useSesion()
  const [parametros, setParametros] = useSearchParams()
  const [distancia, setDistancia] = useState<RadioDonantes>('5')
  const solicitudes = useQuery({
    queryKey: claveSolicitudesHospital(usuario?.id),
    queryFn: obtenerSolicitudesHospital,
  })
  const activas = (solicitudes.data ?? []).filter((solicitud) => solicitudVigente(solicitud, solicitudes.dataUpdatedAt))
  const elegida = parametros.get('solicitud')
  const solicitud = elegida === null ? activas[0] : activas.find((activa) => String(activa.id) === elegida)
  const solicitudId = solicitud?.id
  const coincidencias = useQuery(consultaDonantesCompatiblesHospital(usuario?.id, solicitud))
  const donantes = coincidencias.data?.donantes
  const visibles = useMemo(() => filtrarDonantesPorRadio(donantes ?? [], distancia), [donantes, distancia])

  if (solicitudes.isPending) return <Cargando texto="Cargando solicitudes..." />
  if (solicitudes.isError) return <MensajeError>{mensajeDeError(solicitudes.error)}</MensajeError>

  const grupo = solicitud?.tipo_sangre.codigo.replace('-', '−')

  function elegirSolicitud(id: string) {
    setParametros((actuales) => {
      const siguientes = new URLSearchParams(actuales)
      if (id) siguientes.set('solicitud', id)
      else siguientes.delete('solicitud')
      return siguientes
    })
  }

  return (
    <div className="grid grid-cols-1 gap-[18px] xl:grid-cols-[1.6fr_1fr]">
      <Tarjeta
        titulo={grupo ? `Donantes compatibles · solicitud ${grupo}` : 'Donantes compatibles'}
        subtitulo="Ordenados por cercanía"
        icono={IconUsers}
        extra={
          <Filtros
            opciones={radiosDonantes}
            valor={distancia}
            alCambiar={setDistancia}
          />
        }
      >
        {activas.length > 0 && (
          <div className="mb-4">
            <Selector etiqueta="Solicitud" value={solicitudId ?? ''} onChange={(evento) => elegirSolicitud(evento.target.value)}>
              <option value="" disabled>Elige una solicitud activa</option>
              {activas.map((activa) => (
                <option key={activa.id} value={activa.id}>
                  {activa.tipo_sangre.codigo.replace('-', '−')} · {activa.motivo?.slice(0, 80) || fechaHora(activa.fecha_limite)}
                </option>
              ))}
            </Selector>
          </div>
        )}
        {!solicitud && <Vacio icono={IconUsers} titulo={activas.length ? 'Elige una solicitud activa' : 'No hay solicitudes activas'} />}
        {solicitud && coincidencias.isPending && <Cargando texto="Buscando donantes compatibles..." />}
        {coincidencias.isError && <MensajeError>{mensajeDeError(coincidencias.error)}</MensajeError>}
        {coincidencias.isSuccess && visibles.length === 0 && (
          <Vacio icono={IconUsers} titulo={donantes?.length ? 'No hay donantes en este radio' : 'No hay donantes compatibles'} />
        )}
        {coincidencias.isSuccess && visibles.length > 0 && (
          <Tabla columnas={['Donante', 'Grupo', 'Distancia', 'Última donación', 'Estado', 'Acción']}>
            {visibles.map((donante) => (
              <tr key={donante.id}>
                <td>
                  <div className="flex items-center gap-2.5">
                    <Iniciales nombre="Donante" />
                    <b>Donante compatible</b>
                  </div>
                </td>
                <td><GrupoTabla codigo={donante.tipo_sangre} /></td>
                <td>{donante.distancia_km === null ? 'Sin ubicación' : `${formatoDistancia.format(donante.distancia_km)} km`}</td>
                <td>—</td>
                <td><Etiqueta tono="exito">Apto</Etiqueta></td>
                <td>—</td>
              </tr>
            ))}
          </Tabla>
        )}
      </Tarjeta>

      <Tarjeta titulo="Mapa" subtitulo="Hospital y donantes con ubicación registrada" icono={IconMap2}>
        {!solicitud && <Vacio icono={IconMap2} titulo="Elige una solicitud activa para ver el mapa" />}
        {solicitud && coincidencias.isPending && <Cargando texto="Cargando mapa..." />}
        {coincidencias.isError && <Vacio icono={IconMap2} titulo="Mapa no disponible" />}
        {coincidencias.isSuccess && (
          <MapaDonantesCompatibles
            hospital={coincidencias.data.hospital}
            nombreHospital={usuario?.hospital?.razon_social ?? 'Hospital'}
            donantes={visibles}
            distancia={distancia}
          />
        )}
      </Tarjeta>
    </div>
  )
}

export default PaginaDonantes
