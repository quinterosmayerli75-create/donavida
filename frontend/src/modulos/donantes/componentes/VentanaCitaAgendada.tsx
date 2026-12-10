import { useNavigate } from 'react-router-dom'
import { Boton, Ventana } from '../../../compartido/ui'

export default function VentanaCitaAgendada({ alCerrar }: { alCerrar: () => void }) {
  const navegar = useNavigate()

  return (
    <Ventana titulo="Ya tienes una cita agendada" alCerrar={alCerrar}>
      <p className="text-[13px] text-texto-suave">
        Solo puedes agendar otra cita cuando se resuelva la que tienes pendiente o confirmada.
      </p>
      <div className="mt-4 grid grid-cols-2 gap-2.5">
        <Boton type="button" autoFocus onClick={alCerrar}>Cancelar</Boton>
        <Boton type="button" variante="principal" onClick={() => navegar('/donante/citas')}>Ir a mis citas</Boton>
      </div>
    </Ventana>
  )
}
