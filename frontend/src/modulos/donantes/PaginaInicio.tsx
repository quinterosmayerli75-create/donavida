import { useState } from 'react'
import { Link } from 'react-router-dom'
import { IconAlertCircle, IconBuildingHospital, IconCalendarEvent, IconCircleCheck, IconClock, IconHeartHandshake, IconMapPin, IconNavigation } from '@tabler/icons-react'
import { CarnetDonante } from '../../compartido/maqueta'
import { Boton, Cargando, Etiqueta, GrupoSangre, MensajeError, Tarjeta, Vacio } from '../../compartido/ui'
import { diaBolivia, diaMes, fechaCorta, hora, mensajeDeError } from '../../compartido/utilidades'
import AccionesCita from './componentes/AccionesCita'
import HistorialReal from './componentes/HistorialReal'
import RadarHospitales from './componentes/RadarHospitales'
import VentanaAgendar from './componentes/VentanaAgendar'
import type { PuntoCercano, SolicitudParaDonante } from './apiPortal'
import {
  useBloqueoReserva,
  useCitasDonante,
  useHistorialDonante,
  usePerfilDonante,
  usePuedoDonar,
  usePuntosCercanos,
  useSolicitudesDonante,
} from './consultas'
import {
  cuandoEs,
  diasDesde,
  distanciaAlHospital,
  esUrgente,
  estadoCita,
  fechaSinHora,
  hospitalDeCita,
  lugarDeCita,
  nombreCarnet,
  ordenarPorPrioridad,
  proximaCita,
  textoDistancia,
  textoGrupo,
  unidadesQueFaltan,
} from './logica'

// Donante › Inicio
// Junta el resumen del donante: GET /donante/perfil, /donante/puedo-donar, /donante/historial,
// /donante/citas y /donante/solicitudes.

// Se estima que cada donación de sangre total puede ayudar hasta a 3 personas
const PERSONAS_POR_DONACION = 3

// "Puntos de donación cerca": campañas próximas con cupos, de GET /donante/puntos-cercanos
function PuntosCercanos({ bloqueada, alAgendar }: { bloqueada: boolean; alAgendar: (punto: PuntoCercano) => void }) {
  const consulta = usePuntosCercanos()
  const datos = consulta.data

  return (
    <Tarjeta
      titulo="Puntos de donación cerca"
      subtitulo={datos?.tiene_ubicacion ? `A menos de ${datos.distancia_maxima_km} km` : 'Próximas campañas'}
      icono={IconBuildingHospital}
    >
      {consulta.isLoading && <Cargando />}
      {consulta.isError && <MensajeError>{mensajeDeError(consulta.error)}</MensajeError>}
      {datos && datos.puntos.length === 0 && (
        <Vacio
          icono={IconBuildingHospital}
          titulo="No hay campañas cerca"
          texto={`Puedes ampliar tu distancia máxima (${datos.distancia_maxima_km} km) en Mi perfil.`}
        />
      )}
      {datos && datos.puntos.length > 0 && (
        <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
          {datos.puntos.map((p) => (
            <div key={p.id} className="rounded-2xl bg-fondo p-3.5">
              <div className="flex justify-between text-xs">
                <span className="rounded-full bg-white px-2.5 py-0.5 font-semibold text-texto-suave">
                  {p.distancia_km !== null ? `${p.distancia_km.toFixed(1)} km` : diaMes(p.fecha).dia + ' ' + diaMes(p.fecha).mes}
                </span>
                <span className="font-semibold text-exito">{p.cupos_disponibles} cupos</span>
              </div>
              <b className="mt-2.5 block">{p.nombre}</b>
              <small className="block text-xs text-texto-suave">
                {p.lugar} · {p.hospital.razon_social}
              </small>
              <small className="mb-3 mt-2 flex items-center gap-1 text-xs text-texto-suave">
                <IconClock size={14} />
                {diaBolivia(p.inicio_utc) === diaBolivia() ? 'Hoy' : fechaCorta(p.inicio_utc)}, {hora(p.inicio_utc)} – {hora(p.fin_utc)}
              </small>
              <Boton variante="borde" pequeno className="w-full" disabled={bloqueada} onClick={() => alAgendar(p)}>
                Agendar turno
              </Boton>
            </div>
          ))}
        </div>
      )}
    </Tarjeta>
  )
}

function TarjetaUrgente({ solicitud, km, bloqueada, alAceptar }: { solicitud: SolicitudParaDonante; km: number | null; bloqueada: boolean; alAceptar: () => void }) {
  return (
    <div className="rounded-r-2xl border border-l-4 border-borde border-l-marca bg-white p-[22px]">
      <div className="flex items-center justify-between">
        {esUrgente(solicitud) ? <Etiqueta tono="urgente">Urgente</Etiqueta> : <Etiqueta>Solicitud</Etiqueta>}
        {km !== null && (
          <Etiqueta punto={false}>
            <IconNavigation size={12} /> a {textoDistancia(km)}
          </Etiqueta>
        )}
      </div>
      <div className="mt-3 flex items-center justify-between gap-3">
        <div>
          <h2 className="text-[22px] font-bold">{solicitud.hospital.razon_social}</h2>
          <small className="text-xs text-texto-suave">{solicitud.motivo ?? 'Necesita donantes'}</small>
        </div>
        <div className="rounded-xl bg-marca-suave px-3.5 py-2 text-center text-marca">
          <b className="text-[22px]">{unidadesQueFaltan(solicitud)}</b>
          <small className="block text-[11px]">unidades {solicitud.tipo_sangre.codigo.replace('-', '−')}</small>
        </div>
      </div>
      <p className="mb-4 mt-3 text-[13px] leading-relaxed text-texto-suave">Tu sangre es compatible. Si aceptas, eliges tu horario.</p>
      <div className="flex gap-2.5">
        <Boton variante="principal" className="flex-1 py-3" disabled={bloqueada} onClick={alAceptar}>
          <IconHeartHandshake size={17} />
          Aceptar y agendar
        </Boton>
        <Link to="/donante/solicitudes">
          <Boton>Ver detalle</Boton>
        </Link>
      </div>
    </div>
  )
}

function PaginaInicio() {
  const perfil = usePerfilDonante()
  const puedoDonar = usePuedoDonar()
  const historial = useHistorialDonante()
  const citas = useCitasDonante()
  const solicitudes = useSolicitudesDonante()
  const bloqueo = useBloqueoReserva()
  // Año que se imprime en el carnet, calculado una sola vez
  const [anioActual] = useState(() => new Date().getFullYear())
  const [aceptando, setAceptando] = useState<SolicitudParaDonante | null>(null)
  const [agendandoCampana, setAgendandoCampana] = useState<PuntoCercano | null>(null)

  if (perfil.isLoading) return <Cargando />
  if (perfil.isError || !perfil.data) return <MensajeError>{mensajeDeError(perfil.error)}</MensajeError>

  const datos = perfil.data
  const estado = puedoDonar.data
  const donaciones = historial.data?.total_donaciones ?? 0
  const proxima = proximaCita(citas.data ?? [])
  const urgente = ordenarPorPrioridad(solicitudes.data ?? [])[0] ?? null

  return (
    <div className="space-y-[18px]">
      <Tarjeta>
        <div className="flex flex-wrap items-center gap-[22px]">
          <GrupoSangre codigo={datos.tipo_sangre.codigo} tamano="lg" />
          <div className="min-w-0 flex-1">
            <h2 className="text-[22px] font-bold">
              {datos.nombre} {datos.apellidos}
            </h2>
            <div className="mt-1.5 flex flex-wrap items-center gap-2.5">
              {datos.tipo_sangre.codigo === 'O-' ? (
                <Etiqueta tono="urgente">Donante universal</Etiqueta>
              ) : (
                <Etiqueta>Grupo {datos.tipo_sangre.codigo.replace('-', '−')}</Etiqueta>
              )}
              {datos.zona && (
                <small className="flex items-center gap-1 text-xs text-texto-suave">
                  <IconMapPin size={14} />
                  {datos.zona}
                </small>
              )}
            </div>
          </div>
          {estado &&
            (estado.puede_donar ? (
              <div className="flex items-center gap-3 rounded-2xl bg-exito-suave px-[18px] py-3.5">
                <IconCircleCheck size={28} className="text-exito" />
                <div>
                  <b className="text-exito">Puedes donar</b>
                  <small className="block text-xs text-texto-suave">
                    {estado.fecha_ultima_donacion ? `Última donación hace ${diasDesde(estado.fecha_ultima_donacion)} días` : 'Aún no donaste'}
                  </small>
                </div>
              </div>
            ) : (
              <div className="flex items-center gap-3 rounded-2xl bg-aviso-suave px-[18px] py-3.5">
                <IconAlertCircle size={28} className="text-aviso" />
                <div>
                  <b className="text-aviso">Aún no puedes donar</b>
                  <small className="block text-xs text-texto-suave">
                    Desde el {fechaSinHora(estado.proxima_fecha_para_donar ?? '')} ({estado.dias_restantes} días)
                  </small>
                </div>
              </div>
            ))}
        </div>
      </Tarjeta>

      <RadarHospitales
        perfil={datos}
        solicitudes={solicitudes.data ?? []}
        bloqueada={bloqueo !== null || proxima !== null}
        alAceptar={setAceptando}
      />

      <div className="grid grid-cols-1 gap-[18px] lg:grid-cols-[1fr_1.2fr]">
        <div className="grid content-start gap-[18px]">
          <CarnetDonante
            titular={nombreCarnet(datos)}
            grupo={textoGrupo(datos.tipo_sangre.codigo)}
            vidas={donaciones * PERSONAS_POR_DONACION}
            donaciones={donaciones}
            anio={anioActual}
          />

          <Tarjeta
            titulo="Tu próxima cita"
            icono={IconCalendarEvent}
            extra={proxima && <Etiqueta tono={estadoCita(proxima).tono}>{estadoCita(proxima).texto}</Etiqueta>}
          >
            {proxima ? (
              <>
                <div className="rounded-2xl bg-fondo p-4">
                  <b className="text-[22px]">{cuandoEs(proxima.fecha_hora)}</b>
                  <div className="mt-1.5 font-semibold">{hospitalDeCita(proxima)}</div>
                  <small className="text-xs text-texto-suave">{lugarDeCita(proxima)}</small>
                </div>
                <AccionesCita cita={proxima} />
              </>
            ) : (
              <Vacio icono={IconCalendarEvent} titulo="No tienes citas próximas" texto="Acepta una solicitud o inscríbete en una campaña." />
            )}
          </Tarjeta>
        </div>

        <div className="grid content-start gap-[18px]">
          {urgente ? (
            <TarjetaUrgente
              solicitud={urgente}
              km={distanciaAlHospital(datos, urgente.hospital)}
              bloqueada={bloqueo !== null || proxima !== null}
              alAceptar={() => setAceptando(urgente)}
            />
          ) : (
            <Tarjeta>
              <Vacio icono={IconHeartHandshake} titulo="Ningún hospital necesita tu grupo ahora" texto="Te avisaremos cuando haya una solicitud compatible." />
            </Tarjeta>
          )}

          <PuntosCercanos bloqueada={bloqueo !== null || proxima !== null} alAgendar={setAgendandoCampana} />
        </div>
      </div>

      <HistorialReal />

      {aceptando && <VentanaAgendar origen={{ tipo: 'solicitud', solicitud: aceptando }} alCerrar={() => setAceptando(null)} />}
      {agendandoCampana && (
        <VentanaAgendar origen={{ tipo: 'campana', campana: agendandoCampana }} alCerrar={() => setAgendandoCampana(null)} />
      )}
    </div>
  )
}

export default PaginaInicio
