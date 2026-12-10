import { useState, type FormEvent } from 'react'
import { Link } from 'react-router-dom'
import { IconCalendarEvent, IconClockX } from '@tabler/icons-react'
import { Boton, Campo, MensajeError, MensajeExito, Selector, Ventana } from '../../../compartido/ui'
import { fechaHora, hora, mensajeDeError } from '../../../compartido/utilidades'
import type { CampanaParaDonante, SolicitudParaDonante } from '../apiPortal'
import { useCitasDonante, useReservarCita } from '../consultas'
import { tieneCitaAgendada } from '../logica'
import VentanaCitaAgendada from './VentanaCitaAgendada'

// Módulo 2: Donantes (Maya)
// Ventana para elegir el horario al aceptar una solicitud o inscribirse en una campaña.
// Crea la cita con POST /donante/citas (ruta de Mollo). El backend vuelve a revisar todo:
// regla de los 3 meses, disponibilidad, cupos y que no tenga otra cita activa.

export type OrigenCita = { tipo: 'solicitud'; solicitud: SolicitudParaDonante } | { tipo: 'campana'; campana: CampanaParaDonante }

const MEDIA_HORA = 30 * 60 * 1000

// Fecha → "AAAA-MM-DDTHH:mm" en la hora de la computadora (formato del campo datetime-local)
function aCampoFecha(fecha: Date): string {
  const local = new Date(fecha.getTime() - fecha.getTimezoneOffset() * 60_000)
  return local.toISOString().slice(0, 16)
}

// Horarios cada 30 minutos dentro de la campaña (desde ahora, sin incluir la hora de cierre)
function turnosDeCampana(campana: CampanaParaDonante): string[] {
  const fin = new Date(campana.fin_utc).getTime()
  let turno = new Date(campana.inicio_utc).getTime()
  const turnos: string[] = []
  while (turno < fin) {
    if (turno > Date.now()) turnos.push(new Date(turno).toISOString())
    turno += MEDIA_HORA
  }
  return turnos
}

function VentanaAgendar({ origen, alCerrar }: { origen: OrigenCita; alCerrar: () => void }) {
  const reservar = useReservarCita()
  const citas = useCitasDonante()

  // Solicitud: desde dentro de 1 hora hasta su fecha límite
  // (useState con función: se calcula una sola vez, al abrir la ventana)
  const [primerHorario] = useState(() => new Date(Math.ceil((Date.now() + 60 * 60 * 1000) / MEDIA_HORA) * MEDIA_HORA))
  const [ahora] = useState(() => Date.now())
  const minimo = aCampoFecha(primerHorario)
  const [turnos] = useState(() => (origen.tipo === 'campana' ? turnosDeCampana(origen.campana) : []))

  // ¿Todavía se puede agendar esta solicitud? Hace falta al menos 1 hora antes de su fecha límite.
  const limiteSolicitud = origen.tipo === 'solicitud' ? new Date(origen.solicitud.fecha_limite) : null
  let plazoTerminado: string | null = null
  if (limiteSolicitud !== null && limiteSolicitud.getTime() <= ahora) {
    plazoTerminado = `El plazo de esta solicitud terminó el ${fechaHora(limiteSolicitud.toISOString())}. Ya no se pueden agendar citas.`
  } else if (limiteSolicitud !== null && primerHorario.getTime() > limiteSolicitud.getTime()) {
    plazoTerminado = `La solicitud cierra el ${fechaHora(limiteSolicitud.toISOString())} y las citas se piden con al menos 1 hora de anticipación. Ya no queda tiempo para agendar.`
  }

  const [fechaSolicitud, setFechaSolicitud] = useState(minimo)
  const [turnoCampana, setTurnoCampana] = useState(turnos[0] ?? '')

  const titulo = origen.tipo === 'solicitud' ? origen.solicitud.hospital.razon_social : origen.campana.nombre
  const detalle =
    origen.tipo === 'solicitud'
      ? `Puedes ir hasta el ${fechaHora(origen.solicitud.fecha_limite)}`
      : `${origen.campana.lugar} · ${hora(origen.campana.inicio_utc)} – ${hora(origen.campana.fin_utc)}`

  function confirmar(evento: FormEvent) {
    evento.preventDefault()
    if (origen.tipo === 'solicitud') {
      reservar.mutate({ solicitud_id: origen.solicitud.id, fecha_hora: new Date(fechaSolicitud).toISOString() })
    } else {
      reservar.mutate({ campana_id: origen.campana.id, fecha_hora: turnoCampana })
    }
  }

  if (reservar.isSuccess) {
    return (
      <Ventana titulo="¡Cita agendada!" alCerrar={alCerrar}>
        <MensajeExito>
          Te esperamos el {fechaHora(reservar.data.fecha_hora)} en {titulo}. Te enviamos la confirmación a tu correo.
        </MensajeExito>
        <div className="mt-4 grid grid-cols-2 gap-2.5">
          <Boton onClick={alCerrar}>Cerrar</Boton>
          <Link to="/donante/citas">
            <Boton variante="principal" className="w-full">
              Ver mis citas
            </Boton>
          </Link>
        </div>
      </Ventana>
    )
  }

  if (!reservar.isPending && tieneCitaAgendada(citas.data)) {
    return <VentanaCitaAgendada alCerrar={alCerrar} />
  }

  return (
    <Ventana titulo="Elegir horario" alCerrar={alCerrar}>
      <form onSubmit={confirmar} className="space-y-4">
        <div className="flex items-center gap-3 rounded-2xl bg-fondo p-4">
          <IconCalendarEvent size={22} className="text-marca" />
          <div>
            <b className="block">{titulo}</b>
            <small className="text-xs text-texto-suave">{detalle}</small>
          </div>
        </div>

        {origen.tipo === 'solicitud' && plazoTerminado !== null ? (
          <div className="flex items-start gap-3 rounded-2xl border border-aviso/30 bg-aviso-suave p-4">
            <IconClockX size={22} className="flex-none text-aviso" />
            <div>
              <b className="block text-[13px]">Ya pasó el tiempo para esta solicitud</b>
              <small className="text-xs text-texto-suave">{plazoTerminado}</small>
            </div>
          </div>
        ) : origen.tipo === 'solicitud' ? (
          <Campo
            etiqueta="Día y hora"
            type="datetime-local"
            obligatorio
            min={minimo}
            max={aCampoFecha(new Date(origen.solicitud.fecha_limite))}
            value={fechaSolicitud}
            onChange={(e) => setFechaSolicitud(e.target.value)}
            ayuda={`Elige entre el ${fechaHora(primerHorario.toISOString())} y el ${fechaHora(origen.solicitud.fecha_limite)}`}
          />
        ) : turnos.length > 0 ? (
          <Selector etiqueta="Horario" obligatorio value={turnoCampana} onChange={(e) => setTurnoCampana(e.target.value)}>
            {turnos.map((turno) => (
              <option key={turno} value={turno}>
                {hora(turno)}
              </option>
            ))}
          </Selector>
        ) : (
          <MensajeError>Esta campaña ya no tiene horarios disponibles.</MensajeError>
        )}

        {reservar.isError && <MensajeError>{mensajeDeError(reservar.error)}</MensajeError>}

        <div className="grid grid-cols-2 gap-2.5">
          <Boton type="button" onClick={alCerrar}>
            Cancelar
          </Boton>
          <Boton type="submit" variante="principal" disabled={reservar.isPending || (origen.tipo === 'campana' && turnos.length === 0) || plazoTerminado !== null}>
            {reservar.isPending ? 'Agendando...' : 'Confirmar cita'}
          </Boton>
        </div>
      </form>
    </Ventana>
  )
}

export default VentanaAgendar
