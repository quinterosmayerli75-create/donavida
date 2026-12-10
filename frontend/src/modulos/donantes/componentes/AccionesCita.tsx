import { useNavigate } from 'react-router-dom'
import { IconBrandWhatsapp, IconCalendarRepeat, IconNavigation } from '@tabler/icons-react'
import { Boton, EnlaceBoton, MensajeError } from '../../../compartido/ui'
import { mensajeDeError } from '../../../compartido/utilidades'
import { enlaceWhatsApp } from '../../../compartido/whatsapp'
import { useSesion } from '../../autenticacion/sesion'
import type { CitaDonante } from '../apiPortal'
import { useCancelarCita } from '../consultas'
import { enlaceRuta } from '../logica'

// Módulo 2: Donantes (Maya)
// Acciones de la próxima cita: Ver ruta, Reprogramar, Contactar y Cancelar según corresponda.
//  - Ver ruta: abre Google Maps con el lugar de la cita.
//  - Reprogramar: no hay ruta para mover una cita, así que se cancela (PATCH /donante/citas/{id}/cancelar)
//    y se lleva al donante a elegir un horario nuevo en Solicitudes o Campañas.

function mensajeParaHospital(cita: CitaDonante, nombre: string) {
  const grupo = cita.solicitud?.tipo_sangre?.codigo
  const motivo = cita.campana
    ? `me inscribí a la campaña ${cita.campana.nombre}`
    : `agendé una cita para donar sangre${grupo ? ` de tipo ${grupo}` : ''}`

  return `Hola, buenas soy ${nombre} y ${motivo}. Quisiera saber más información al respecto.`
}

function AccionesCita({ cita, conCancelar = false }: { cita: CitaDonante; conCancelar?: boolean }) {
  const navegar = useNavigate()
  const cancelar = useCancelarCita()
  const { usuario } = useSesion()
  const hospital = cita.solicitud?.hospital ?? cita.campana?.hospital
  const contacto = usuario ? enlaceWhatsApp(hospital?.whatsapp, mensajeParaHospital(cita, usuario.nombre)) : null
  const columnas = conCancelar && contacto ? '@min-[36rem]:grid-cols-4' : conCancelar || contacto ? '@min-[27rem]:grid-cols-3' : ''

  function reprogramar() {
    if (!confirm('Para reprogramar se cancela esta cita y eliges un nuevo horario. ¿Continuar?')) return
    cancelar.mutate(cita.id, {
      onSuccess: () => navegar(cita.campana ? '/donante/campanas' : '/donante/solicitudes'),
    })
  }

  function cancelarCita() {
    if (!confirm('¿Seguro que quieres cancelar esta cita?')) return
    cancelar.mutate(cita.id)
  }

  return (
    <>
      <div className="@container mt-3">
        <div className={`grid gap-2.5 @min-[18rem]:grid-cols-2 ${columnas}`}>
          <EnlaceBoton href={enlaceRuta(cita)} target="_blank" rel="noopener noreferrer">
            <IconNavigation size={16} />
            Ver ruta
          </EnlaceBoton>
          <Boton onClick={reprogramar} disabled={cancelar.isPending}>
            <IconCalendarRepeat size={16} />
            Reprogramar
          </Boton>
          {contacto && (
            <EnlaceBoton href={contacto} target="_blank" rel="noopener noreferrer" variante="exito">
              <IconBrandWhatsapp size={16} aria-hidden="true" />
              Contactar
            </EnlaceBoton>
          )}
          {conCancelar && (
            <Boton variante="borde" className="text-marca" onClick={cancelarCita} disabled={cancelar.isPending}>
              Cancelar
            </Boton>
          )}
        </div>
      </div>
      {cancelar.isError && (
        <div className="mt-3">
          <MensajeError>{mensajeDeError(cancelar.error)}</MensajeError>
        </div>
      )}
    </>
  )
}

export default AccionesCita
