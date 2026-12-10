import { Link } from 'react-router-dom'
import { IconCalendar, IconCalendarEvent, IconClock, IconHistory, IconId, IconToolsKitchen2 } from '@tabler/icons-react'
import { Cuadro, Fila } from '../../compartido/maqueta'
import { Boton, Cargando, Etiqueta, MensajeError, Tarjeta, Vacio } from '../../compartido/ui'
import { fechaCorta, mensajeDeError } from '../../compartido/utilidades'
import AccionesCita from './componentes/AccionesCita'
import { useCitasDonante } from './consultas'
import { cuandoEs, estadoCita, hospitalDeCita, lugarDeCita, proximaCita } from './logica'

// Donante › Mis citas
// GET /donante/citas (ruta de Mollo). La próxima cita es la primera pendiente/confirmada que no pasó;
// el resto va a "Citas anteriores". Cancelar usa PATCH /donante/citas/{id}/cancelar.

const consejos = [
  { icono: IconClock, texto: 'Llega 15 minutos antes' },
  { icono: IconId, texto: 'Lleva tu carnet de identidad' },
  { icono: IconToolsKitchen2, texto: 'Come algo liviano antes' },
]

function PaginaMisCitas() {
  const citas = useCitasDonante()

  if (citas.isLoading) return <Cargando />
  if (citas.isError) return <MensajeError>{mensajeDeError(citas.error)}</MensajeError>

  const todas = citas.data ?? []
  const proxima = proximaCita(todas)
  const anteriores = todas.filter((c) => c.id !== proxima?.id).sort((a, b) => b.fecha_hora.localeCompare(a.fecha_hora))

  return (
    <div className="grid grid-cols-1 gap-[18px] lg:grid-cols-2">
      <Tarjeta
        titulo="Próxima cita"
        icono={IconCalendarEvent}
        extra={proxima && <Etiqueta tono={estadoCita(proxima).tono}>{estadoCita(proxima).texto}</Etiqueta>}
      >
        {proxima ? (
          <>
            <div className="rounded-2xl bg-fondo p-[18px]">
              <b className="text-2xl">{cuandoEs(proxima.fecha_hora)}</b>
              <div className="mt-1.5 font-semibold">{hospitalDeCita(proxima)}</div>
              <small className="text-xs text-texto-suave">{lugarDeCita(proxima)}</small>
            </div>
            <div className="mt-3.5">
              {consejos.map(({ icono: IconoConsejo, texto }) => (
                <Fila key={texto}>
                  <Cuadro redondo className="h-[34px] w-[34px]">
                    <IconoConsejo size={17} />
                  </Cuadro>
                  <b className="text-[13px] font-medium">{texto}</b>
                </Fila>
              ))}
            </div>
            <AccionesCita cita={proxima} conCancelar />
          </>
        ) : (
          <>
            <Vacio icono={IconCalendarEvent} titulo="No tienes citas próximas" texto="Acepta una solicitud o inscríbete en una campaña." />
            <div className="grid grid-cols-2 gap-2.5">
              <Link to="/donante/solicitudes">
                <Boton variante="principal" className="w-full">
                  Ver solicitudes
                </Boton>
              </Link>
              <Link to="/donante/campanas">
                <Boton className="w-full">Ver campañas</Boton>
              </Link>
            </div>
          </>
        )}
      </Tarjeta>

      <Tarjeta titulo="Citas anteriores" icono={IconHistory}>
        {anteriores.length === 0 && <Vacio icono={IconHistory} titulo="Aún no tienes citas anteriores" />}
        {anteriores.map((c) => {
          const estado = estadoCita(c)
          return (
            <Fila key={c.id}>
              <Cuadro tono="neutro" redondo>
                <IconCalendar size={19} />
              </Cuadro>
              <div className="min-w-0 flex-1">
                <b className="block">{hospitalDeCita(c)}</b>
                <small className="mt-0.5 block text-xs text-texto-suave">{fechaCorta(c.fecha_hora)}</small>
              </div>
              <Etiqueta tono={estado.tono}>{estado.texto}</Etiqueta>
            </Fila>
          )
        })}
      </Tarjeta>
    </div>
  )
}

export default PaginaMisCitas
