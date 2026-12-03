import { useMemo, useState } from 'react'
import { IconAlertTriangle, IconBrandWhatsapp, IconCalendarEvent, IconDroplet, IconHistory, IconMap2, IconUserCheck } from '@tabler/icons-react'
import { useQuery } from '@tanstack/react-query'
import { useNavigate } from 'react-router-dom'
import { Cuadro, Fila, SelectorGrupos, TablaCitasHospital } from '../../compartido/maqueta'
import { Boton, Cargando, Cifra, Etiqueta, Filtros, MensajeError, Tarjeta, Vacio } from '../../compartido/ui'
import { diaBolivia, fechaHora, mensajeDeError } from '../../compartido/utilidades'
import { useSesion } from '../autenticacion/sesion'
import { resumenAgendaHospital } from './agendaResumen'
import { obtenerCitasHospital, obtenerIndicadoresHospital, obtenerPerfilHospital, obtenerSolicitudesHospital } from './api'
import { filtrarDonantesPorRadio, radiosDonantes, type RadioDonantes } from './radar'
import { claveSolicitudesHospital, consultaDonantesCompatiblesHospital, solicitudUrgente, solicitudVigente } from './solicitudes'
import MapaDonantesCompatibles from './MapaDonantesCompatibles'

const tituloAgenda = 'Citas y donaciones de hoy'

function enlaceWhatsApp(telefono: string | null | undefined) {
  if (!telefono) return null

  const compacto = telefono.replace(/[\s().-]/g, '')
  const prefijoInternacional = /^(\+|00)/
  const numero = compacto.replace(prefijoInternacional, '')
  if (!/^[1-9]\d{7,14}$/.test(numero)) return null

  const internacional = numero.length === 8 && !prefijoInternacional.test(compacto) ? `591${numero}` : numero
  if (internacional.startsWith('591') && !/^591[1-9]\d{7}$/.test(internacional)) return null

  return `https://wa.me/${internacional}`
}

function PaginaResumenHospital() {
  const { usuario } = useSesion()
  const navegar = useNavigate()
  const [grupoElegido, setGrupoElegido] = useState<string | null>(null)
  const [distancia, setDistancia] = useState<RadioDonantes>('5')
  const [filtroCitas, setFiltroCitas] = useState('todos')

  const perfil = useQuery({ queryKey: ['hospital', 'perfil', usuario?.id], queryFn: obtenerPerfilHospital })
  const indicadores = useQuery({ queryKey: ['hospital', 'indicadores', usuario?.id], queryFn: obtenerIndicadoresHospital })
  const solicitudes = useQuery({ queryKey: claveSolicitudesHospital(usuario?.id), queryFn: obtenerSolicitudesHospital })
  const citas = useQuery({ queryKey: ['hospital', 'citas', usuario?.id], queryFn: obtenerCitasHospital })

  const vigentes = (solicitudes.data ?? []).filter((solicitud) => solicitudVigente(solicitud, solicitudes.dataUpdatedAt))
  const urgentes = vigentes.filter(solicitudUrgente)
  const gruposUrgentes = [...new Set(urgentes.map((solicitud) => solicitud.tipo_sangre.codigo.replace('-', '−')))]
  const grupos = indicadores.data?.donaciones_por_tipo_sangre.map((tipo) => tipo.tipo_sangre) ?? []
  const grupo = grupoElegido ?? urgentes[0]?.tipo_sangre.codigo ?? vigentes[0]?.tipo_sangre.codigo ?? ''
  const grupoVisible = grupo.replace('-', '−')
  const solicitud = urgentes.find(({ tipo_sangre }) => tipo_sangre.codigo === grupo)
    ?? vigentes.find(({ tipo_sangre }) => tipo_sangre.codigo === grupo)

  const coincidencias = useQuery(consultaDonantesCompatiblesHospital(usuario?.id, solicitud))
  const donantesEncontrados = coincidencias.isSuccess ? coincidencias.data.donantes : undefined
  const donantes = useMemo(() => filtrarDonantesPorRadio(donantesEncontrados ?? [], distancia), [donantesEncontrados, distancia])
  const hospital = coincidencias.data?.hospital ?? (perfil.data && {
    id: perfil.data.id,
    latitud: Number.parseFloat(perfil.data.latitud),
    longitud: Number.parseFloat(perfil.data.longitud),
  })
  const mapaDisponible = hospital !== undefined && Number.isFinite(hospital.latitud) && Number.isFinite(hospital.longitud)
  const cargandoMapa = solicitudes.isPending || (solicitud !== undefined && coincidencias.isPending) || (!mapaDisponible && perfil.isPending)
  const errorMapa = solicitudes.error ?? coincidencias.error ?? (mapaDisponible ? null : perfil.error)
  const agenda = resumenAgendaHospital(citas.data ?? [], diaBolivia(new Date(citas.dataUpdatedAt)))
  const whatsapp = enlaceWhatsApp(perfil.data?.whatsapp)

  return (
    <div className="space-y-[18px]">
      {whatsapp && (
        <div className="flex justify-end">
          <a
            href={whatsapp}
            target="_blank"
            rel="noopener noreferrer"
            className="inline-flex items-center gap-1.5 rounded-xl border border-borde bg-white px-3 py-1.5 text-xs font-semibold transition hover:bg-fondo focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca"
          >
            <IconBrandWhatsapp size={17} aria-hidden="true" className="text-exito" />
            Abrir WhatsApp
          </a>
        </div>
      )}
      <div className="grid grid-cols-1 gap-[18px] sm:grid-cols-2 xl:grid-cols-4">
        <Cifra
          titulo="Urgencias activas"
          valor={solicitudes.isSuccess ? urgentes.length : '—'}
          extra={solicitudes.isSuccess && gruposUrgentes.length > 0 && <Etiqueta tono="urgente">{gruposUrgentes.join(', ')}</Etiqueta>}
          detalle="Necesitan donantes ya"
          icono={IconAlertTriangle}
        />
        <Cifra
          titulo="Donantes aptos"
          valor={coincidencias.isSuccess ? donantes.length : '—'}
          extra={grupoVisible && <Etiqueta tono="exito">{grupoVisible}</Etiqueta>}
          detalle="Para el grupo y la distancia elegidos"
          icono={IconUserCheck}
          color="#16A34A"
        />
        <Cifra titulo="Citas para hoy" valor={citas.isSuccess ? agenda.citas : '—'} detalle="Citas agendadas" icono={IconCalendarEvent} color="#2563EB" />
        <Cifra titulo="Donaciones hoy" valor={citas.isSuccess ? agenda.donaciones : '—'} detalle="Donaciones válidas" icono={IconDroplet} />
      </div>

      <div className="grid grid-cols-1 gap-[18px] lg:grid-cols-[1.5fr_1fr]">
        <div className="grid content-start gap-[18px]">
          <Tarjeta titulo="Selector rápido" subtitulo="Elige un grupo para buscar donantes" icono={IconDroplet}>
            {indicadores.isPending && <Cargando texto="Cargando grupos sanguíneos..." />}
            {indicadores.isError && <MensajeError>{mensajeDeError(indicadores.error)}</MensajeError>}
            {indicadores.isSuccess && <SelectorGrupos grupos={grupos} elegido={grupo} alElegir={setGrupoElegido} />}
            <div className="mt-3.5 flex flex-wrap items-center gap-[18px] text-[13px] text-texto-suave">
              <span>Distancia</span>
              <Filtros opciones={radiosDonantes} valor={distancia} alCambiar={setDistancia} />
            </div>
          </Tarjeta>

          <Tarjeta
            titulo="Solicitudes urgentes"
            icono={IconAlertTriangle}
            extra={solicitudes.isSuccess && <Etiqueta tono="urgente">{urgentes.length} {urgentes.length === 1 ? 'pendiente' : 'pendientes'}</Etiqueta>}
          >
            {solicitudes.isPending && <Cargando texto="Cargando solicitudes..." />}
            {solicitudes.isError && <MensajeError>{mensajeDeError(solicitudes.error)}</MensajeError>}
            {solicitudes.isSuccess && urgentes.length === 0 && <Vacio icono={IconAlertTriangle} titulo="No hay solicitudes urgentes activas" />}
            {solicitudes.isSuccess && urgentes.map((urgente) => (
              <Fila key={urgente.id}>
                <Cuadro tono={urgente.prioridad === 'critica' ? 'solido' : 'suave'} className="flex-col leading-tight">
                  {urgente.tipo_sangre.codigo.replace('-', '−')}
                  <small className="text-[10px] font-medium">{urgente.unidades_requeridas} u</small>
                </Cuadro>
                <div className="min-w-0 flex-1">
                  <b className="block truncate">{urgente.motivo ?? 'Solicitud de sangre'}</b>
                  <small className="mt-0.5 block text-xs text-texto-suave">Vence el {fechaHora(urgente.fecha_limite)}</small>
                  <small className="mt-0.5 block text-xs text-texto-suave">
                    {urgente.unidades_confirmadas} de {urgente.unidades_requeridas} unidades confirmadas
                  </small>
                </div>
                <Boton variante="borde" pequeno onClick={() => navegar(`/hospital/donantes?solicitud=${urgente.id}`)}>
                  Buscar donantes
                </Boton>
              </Fila>
            ))}
          </Tarjeta>
        </div>

        <Tarjeta titulo="Donantes cerca" subtitulo="Hospital y donantes con ubicación registrada" icono={IconMap2}>
          {mapaDisponible && (
            <MapaDonantesCompatibles
              hospital={hospital}
              nombreHospital={usuario?.hospital?.razon_social ?? 'Hospital'}
              donantes={donantes}
            />
          )}
          {cargandoMapa && <Cargando texto={mapaDisponible ? 'Buscando donantes compatibles...' : 'Cargando mapa...'} />}
          {errorMapa && <div className="mt-3.5"><MensajeError>{mensajeDeError(errorMapa)}</MensajeError></div>}
          {!mapaDisponible && !cargandoMapa && !errorMapa && <Vacio icono={IconMap2} titulo="Ubicación del hospital no disponible" />}
          {solicitudes.isSuccess && !solicitud && (
            <p className="mt-3.5 text-sm text-texto-suave">{grupo ? 'No hay una solicitud activa para este grupo' : 'No hay solicitudes activas'}</p>
          )}
        </Tarjeta>
      </div>

      {citas.isSuccess ? (
        <TablaCitasHospital titulo={tituloAgenda} filas={agenda.filas} filtro={filtroCitas} alFiltrar={setFiltroCitas} soloConsulta />
      ) : (
        <Tarjeta titulo={tituloAgenda} icono={IconHistory}>
          {citas.isPending ? <Cargando texto="Cargando agenda..." /> : <MensajeError>{mensajeDeError(citas.error)}</MensajeError>}
        </Tarjeta>
      )}
    </div>
  )
}

export default PaginaResumenHospital
