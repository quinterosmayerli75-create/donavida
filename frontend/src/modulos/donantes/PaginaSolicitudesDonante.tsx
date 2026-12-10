import { useState } from 'react'
import { IconBrandWhatsapp, IconBuildingHospital, IconDroplet, IconNavigation } from '@tabler/icons-react'
import { Cuadro, Fila } from '../../compartido/maqueta'
import { Boton, Cargando, Etiqueta, Filtros, MensajeError, Tarjeta, Vacio } from '../../compartido/ui'
import { fechaHora, mensajeDeError } from '../../compartido/utilidades'
import VentanaAgendar from './componentes/VentanaAgendar'
import VentanaCitaAgendada from './componentes/VentanaCitaAgendada'
import type { SolicitudParaDonante } from './apiPortal'
import { useBloqueoReserva, useCitasDonante, usePerfilDonante, useSolicitudesDonante } from './consultas'
import { distanciaAlHospital, esUrgente, ordenarPorPrioridad, textoDistancia, tieneCitaAgendada, unidadesQueFaltan } from './logica'

// Donante › Solicitudes
// GET /donante/solicitudes: solo llegan las solicitudes abiertas compatibles con su tipo de sangre.
// "Aceptar" abre la ventana para elegir horario y crea la cita con POST /donante/citas.

type Filtro = 'todas' | 'urgentes' | 'cerca'

const KM_CERCA = 5

// Mensaje listo para WhatsApp (wa.me abre la app y deja elegir a quién mandarlo)
function enlaceWhatsapp(solicitud: SolicitudParaDonante, faltan: number): string {
  const texto =
    `🩸 ${solicitud.hospital.razon_social} necesita sangre ${solicitud.tipo_sangre.codigo} ` +
    `(${faltan} ${faltan === 1 ? 'unidad' : 'unidades'}) hasta el ${fechaHora(solicitud.fecha_limite)}. ` +
    `Si puedes donar, regístrate en DonaVida: ${window.location.origin}/registro`
  return `https://wa.me/?text=${encodeURIComponent(texto)}`
}

function PaginaSolicitudesDonante() {
  const [filtro, setFiltro] = useState<Filtro>('todas')
  const [elegida, setElegida] = useState<SolicitudParaDonante | null>(null)
  const [mostrarCitaAgendada, setMostrarCitaAgendada] = useState(false)
  const solicitudes = useSolicitudesDonante()
  const perfil = usePerfilDonante()
  const citas = useCitasDonante()
  const bloqueo = useBloqueoReserva()
  const citaAgendada = tieneCitaAgendada(citas.data)

  const conDistancia = ordenarPorPrioridad(solicitudes.data ?? []).map((solicitud) => ({
    solicitud,
    km: distanciaAlHospital(perfil.data, solicitud.hospital),
  }))

  let visibles = conDistancia
  if (filtro === 'urgentes') visibles = conDistancia.filter(({ solicitud }) => esUrgente(solicitud))
  if (filtro === 'cerca') {
    visibles = conDistancia.filter(({ km }) => km !== null && km <= KM_CERCA).sort((a, b) => (a.km ?? 0) - (b.km ?? 0))
  }

  function aceptar(solicitud: SolicitudParaDonante) {
    if (citaAgendada) setMostrarCitaAgendada(true)
    else setElegida(solicitud)
  }

  return (
    <>
      <Tarjeta
        titulo="Hospitales que necesitan tu ayuda"
        subtitulo="Solo ves las que puedes atender"
        icono={IconDroplet}
        extra={
          <Filtros
            opciones={[
              ['todas', 'Todas'],
              ['urgentes', 'Urgentes'],
              ['cerca', 'Cerca'],
            ]}
            valor={filtro}
            alCambiar={setFiltro}
          />
        }
      >
        {bloqueo && (
          <div className="mb-4">
            <MensajeError>{bloqueo}</MensajeError>
          </div>
        )}

        {solicitudes.isLoading && <Cargando />}
        {solicitudes.isError && <MensajeError>{mensajeDeError(solicitudes.error)}</MensajeError>}
        {citas.isError && citas.data === undefined && (
          <div className="mb-4 flex flex-wrap items-center gap-2.5">
            <MensajeError>No se pudieron consultar tus citas.</MensajeError>
            <Boton pequeno onClick={() => citas.refetch()}>Reintentar</Boton>
          </div>
        )}

        {solicitudes.isSuccess && visibles.length === 0 && (
          <Vacio
            icono={IconDroplet}
            titulo={filtro === 'todas' ? 'No hay solicitudes para tu grupo' : 'Nada con este filtro'}
            texto={
              filtro === 'cerca' && perfil.data?.latitud === null
                ? 'Marca tu ubicación en Mi perfil para ver las que están cerca.'
                : 'Te avisaremos cuando un hospital necesite tu sangre.'
            }
          />
        )}

        {visibles.map(({ solicitud, km }) => {
          const urgente = esUrgente(solicitud)
          const faltan = unidadesQueFaltan(solicitud)
          return (
            // En el celular las etiquetas y botones bajan a una segunda línea para que no se salgan de la pantalla
            <Fila key={solicitud.id} className="flex-wrap sm:flex-nowrap">
              <Cuadro tono={urgente ? 'solido' : 'neutro'}>
                <IconBuildingHospital size={20} />
              </Cuadro>
              <div className="min-w-0 flex-1">
                <b className="block">{solicitud.hospital.razon_social}</b>
                <small className="mt-0.5 block text-xs text-texto-suave">
                  {solicitud.motivo ?? 'Necesita donantes'} · {faltan} {faltan === 1 ? 'unidad' : 'unidades'} · hasta{' '}
                  {fechaHora(solicitud.fecha_limite)}
                </small>
              </div>
              <div className="flex w-full flex-wrap items-center gap-2 sm:w-auto sm:flex-nowrap sm:gap-3.5">
              {km !== null && (
                <Etiqueta punto={false}>
                  <IconNavigation size={12} /> {textoDistancia(km)}
                </Etiqueta>
              )}
              {urgente ? <Etiqueta tono="urgente">Urgente</Etiqueta> : <Etiqueta>Normal</Etiqueta>}
              {/* Compartir la urgencia con amigos y familia: más personas compatibles se enteran */}
              <a
                href={enlaceWhatsapp(solicitud, faltan)}
                target="_blank"
                rel="noreferrer"
                title="Compartir por WhatsApp"
                aria-label="Compartir por WhatsApp"
                className="grid h-8 w-8 flex-none place-items-center rounded-full border border-borde text-exito hover:bg-exito-suave"
              >
                <IconBrandWhatsapp size={17} />
              </a>
              <Boton
                className="ml-auto sm:ml-0"
                variante={urgente && !citaAgendada ? 'principal' : 'borde'}
                pequeno
                disabled={!citaAgendada && (bloqueo !== null || citas.data === undefined)}
                onClick={() => aceptar(solicitud)}
              >
                {citaAgendada ? 'No Disponible' : citas.isPending ? 'Verificando…' : 'Aceptar'}
              </Boton>
              </div>
            </Fila>
          )
        })}
      </Tarjeta>

      {elegida && <VentanaAgendar origen={{ tipo: 'solicitud', solicitud: elegida }} alCerrar={() => setElegida(null)} />}
      {mostrarCitaAgendada && <VentanaCitaAgendada alCerrar={() => setMostrarCitaAgendada(false)} />}
    </>
  )
}

export default PaginaSolicitudesDonante
