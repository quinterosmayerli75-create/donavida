import { useState } from 'react'
import { IconSpeakerphone } from '@tabler/icons-react'
import { TarjetasCampanas, type CampanaTarjeta } from '../../compartido/maqueta'
import { Cargando, MensajeError, Tarjeta, Vacio } from '../../compartido/ui'
import { diaMes, hora, mensajeDeError } from '../../compartido/utilidades'
import VentanaAgendar from './componentes/VentanaAgendar'
import type { CampanaParaDonante } from './apiPortal'
import { useBloqueoReserva, useCampanasDonante } from './consultas'

// Donante › Campañas
// GET /donante/campanas: campañas próximas con cupos libres (ruta de Mollo).
// "Inscribirme" abre la ventana para elegir horario y crea la cita con POST /donante/citas.

function aTarjeta(campana: CampanaParaDonante): CampanaTarjeta {
  const { dia, mes } = diaMes(campana.fecha)
  return {
    mes,
    dia,
    nombre: campana.nombre,
    lugar: campana.lugar,
    hospital: campana.hospital.razon_social,
    horario: `${hora(campana.inicio_utc)} – ${hora(campana.fin_utc)}`,
    inscritos: campana.cupos_ocupados,
    cupos: campana.cupos,
  }
}

function PaginaCampanasDonante() {
  const campanas = useCampanasDonante()
  const bloqueo = useBloqueoReserva()
  const [elegida, setElegida] = useState<CampanaParaDonante | null>(null)

  if (campanas.isLoading) return <Cargando />
  if (campanas.isError) return <MensajeError>{mensajeDeError(campanas.error)}</MensajeError>

  const lista = campanas.data ?? []

  if (lista.length === 0) {
    return (
      <Tarjeta>
        <Vacio icono={IconSpeakerphone} titulo="No hay campañas próximas" texto="Cuando un hospital publique una jornada, la verás aquí." />
      </Tarjeta>
    )
  }

  return (
    <div className="space-y-[18px]">
      {bloqueo && <MensajeError>{bloqueo}</MensajeError>}
      <TarjetasCampanas
        campanas={lista.map(aTarjeta)}
        modo="donante"
        alPulsar={(_campana, indice) => setElegida(lista[indice])}
        botonDeshabilitado={bloqueo !== null}
      />
      {elegida && <VentanaAgendar origen={{ tipo: 'campana', campana: elegida }} alCerrar={() => setElegida(null)} />}
    </div>
  )
}

export default PaginaCampanasDonante
