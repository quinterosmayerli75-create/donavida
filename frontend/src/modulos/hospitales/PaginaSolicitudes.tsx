import { useState } from 'react'
import { IconActivity, IconAlertTriangle, IconArrowRight, IconCircleCheck, IconCirclePlus, IconDroplet, IconMapPin } from '@tabler/icons-react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { useNavigate, useSearchParams } from 'react-router-dom'
import { Cuadro, Detalle, Fila, Progreso } from '../../compartido/maqueta'
import { Boton, Cargando, Cifra, Etiqueta, Filtros, MensajeError, MensajeExito, Tarjeta, Vacio, Ventana } from '../../compartido/ui'
import { fechaHora, mensajeDeError } from '../../compartido/utilidades'
import { useSesion } from '../autenticacion/sesion'
import { cancelarSolicitudHospital, obtenerSolicitudesHospital, prioridadesSolicitud, type SolicitudHospital } from './api'
import { claveSolicitudesHospital, solicitudUrgente, solicitudVigente } from './solicitudes'
import VentanaSolicitud from './VentanaSolicitud'

type Filtro = 'todas' | 'urgentes' | 'completadas'
type VentanaAbierta = { modo: 'detalle' | 'editar'; id: number }

const estados = {
  urgente: { texto: 'Urgente', tono: 'urgente' },
  normal: { texto: 'Normal', tono: 'neutro' },
  cubierta: { texto: 'Completada', tono: 'exito' },
  cerrada: { texto: 'Cerrada', tono: 'neutro' },
  cancelada: { texto: 'Cancelada', tono: 'neutro' },
  vencida: { texto: 'Vencida', tono: 'aviso' },
} as const

function estadoVisible(solicitud: SolicitudHospital, fechaConsulta: number): keyof typeof estados {
  if (solicitud.estado !== 'abierta') return solicitud.estado
  if (!solicitudVigente(solicitud, fechaConsulta)) return 'vencida'
  return solicitudUrgente(solicitud) ? 'urgente' : 'normal'
}

function PaginaSolicitudes() {
  const { usuario } = useSesion()
  const [filtro, setFiltro] = useState<Filtro>('todas')
  const [ventana, setVentana] = useState<VentanaAbierta | null>(null)
  const [mensaje, setMensaje] = useState<string | null>(null)
  const [parametros, setParametros] = useSearchParams()
  const navegar = useNavigate()
  const clienteConsultas = useQueryClient()
  const claveSolicitudes = claveSolicitudesHospital(usuario?.id)
  const consulta = useQuery({
    queryKey: claveSolicitudes,
    queryFn: obtenerSolicitudesHospital,
  })
  const cancelar = useMutation({
    mutationFn: cancelarSolicitudHospital,
    onSuccess: () => actualizarLista('Solicitud cancelada.'),
  })
  const creando = parametros.get('nueva') === '1'

  function cerrarNueva() {
    setParametros((actuales) => {
      const siguientes = new URLSearchParams(actuales)
      siguientes.delete('nueva')
      return siguientes
    }, { replace: true })
  }

  function actualizarLista(resultado: string) {
    setVentana(null)
    setFiltro('todas')
    setMensaje(resultado)
    return clienteConsultas.invalidateQueries({ queryKey: claveSolicitudes })
  }

  if (consulta.isPending) return <Cargando texto="Cargando solicitudes..." />
  if (consulta.isError) return <MensajeError>{mensajeDeError(consulta.error)}</MensajeError>

  const filas = consulta.data.map((solicitud) => ({ solicitud, estado: estadoVisible(solicitud, consulta.dataUpdatedAt) }))
  const activas = filas.filter(({ estado }) => estado === 'urgente' || estado === 'normal')
  const urgentes = activas.filter(({ estado }) => estado === 'urgente')
  const completadas = filas.filter(({ estado }) => estado === 'cubierta')
  const unidadesPedidas = activas.reduce((total, { solicitud }) => total + solicitud.unidades_requeridas, 0)
  const visibles = { todas: filas, urgentes, completadas }[filtro]
  const detalle = consulta.data.find((solicitud) => solicitud.id === ventana?.id)
  const nombreHospital = usuario?.hospital?.razon_social

  return (
    <div className="space-y-[18px]">
      <Boton variante="principal" className="sm:hidden" onClick={() => setParametros({ nueva: '1' })}>
        <IconCirclePlus size={17} />
        Nueva solicitud
      </Boton>
      {mensaje && <div role="status"><MensajeExito>{mensaje}</MensajeExito></div>}

      <div className="grid grid-cols-1 gap-[18px] sm:grid-cols-2 xl:grid-cols-4">
        <Cifra titulo="Activas" valor={activas.length} detalle="En curso" icono={IconDroplet} />
        <Cifra titulo="Urgentes" valor={urgentes.length} detalle="Prioridad alta o crítica" icono={IconAlertTriangle} />
        <Cifra titulo="Unidades pedidas" valor={unidadesPedidas} detalle="En solicitudes activas" icono={IconActivity} color="#2563EB" />
        <Cifra titulo="Completadas" valor={completadas.length} detalle="Solicitudes cubiertas" icono={IconCircleCheck} color="#16A34A" />
      </div>

      <Tarjeta
        titulo="Solicitudes en curso"
        icono={IconDroplet}
        extra={
          <Filtros
            opciones={[
              ['todas', 'Todas'],
              ['urgentes', 'Urgentes'],
              ['completadas', 'Completadas'],
            ]}
            valor={filtro}
            alCambiar={setFiltro}
          />
        }
      >
        {visibles.length === 0 && (
          <Vacio icono={IconDroplet} titulo={filtro === 'todas' ? 'Aún no hay solicitudes' : 'No hay solicitudes para este filtro'} />
        )}

        {visibles.map(({ solicitud, estado }) => (
          <Fila key={solicitud.id}>
            <Cuadro tono={estado === 'urgente' ? 'solido' : 'suave'} redondo>
              {solicitud.tipo_sangre.codigo.replace('-', '−')}
            </Cuadro>
            <div className="min-w-0 flex-1">
              <b className="block truncate">{solicitud.motivo ?? 'Solicitud de sangre'}</b>
              <Detalle icono={IconMapPin}>
                {nombreHospital && `${nombreHospital} · `}
                {solicitud.unidades_requeridas} {solicitud.unidades_requeridas === 1 ? 'unidad' : 'unidades'}
              </Detalle>
            </div>
            <div className="text-right text-xs text-texto-suave">
              {solicitud.unidades_confirmadas} de {solicitud.unidades_requeridas} unidades
              <br />
              <Progreso porcentaje={(solicitud.unidades_confirmadas / Math.max(1, solicitud.unidades_requeridas)) * 100} />
            </div>
            <Etiqueta tono={estados[estado].tono}>{estados[estado].texto}</Etiqueta>
            <Boton
              variante="borde"
              pequeno
              onClick={() => {
                cancelar.reset()
                setVentana({ modo: 'detalle', id: solicitud.id })
              }}
            >
              Ver detalle <IconArrowRight size={14} />
            </Boton>
          </Fila>
        ))}
      </Tarjeta>

      {creando && (
        <VentanaSolicitud
          alCerrar={cerrarNueva}
          alGuardar={(resultado) => {
            cerrarNueva()
            return actualizarLista(resultado)
          }}
        />
      )}

      {!creando && detalle && ventana?.modo === 'editar' && (
        <VentanaSolicitud
          key={detalle.id}
          solicitud={detalle}
          alCerrar={() => setVentana({ modo: 'detalle', id: detalle.id })}
          alGuardar={actualizarLista}
        />
      )}

      {!creando && detalle && ventana?.modo === 'detalle' && (
        <Ventana
          titulo="Detalle de solicitud"
          alCerrar={() => {
            if (!cancelar.isPending) setVentana(null)
          }}
        >
          <p className="mb-4 whitespace-pre-wrap wrap-anywhere">{detalle.motivo ?? 'Solicitud de sangre'}</p>
          <dl className="grid grid-cols-2 gap-4 text-sm">
            <div>
              <dt className="text-texto-suave">Tipo de sangre</dt>
              <dd className="font-semibold">{detalle.tipo_sangre.codigo.replace('-', '−')}</dd>
            </div>
            <div>
              <dt className="text-texto-suave">Prioridad</dt>
              <dd className="font-semibold">{prioridadesSolicitud[detalle.prioridad]}</dd>
            </div>
            <div>
              <dt className="text-texto-suave">Fecha límite</dt>
              <dd className="font-semibold">{fechaHora(detalle.fecha_limite)}</dd>
            </div>
            <div>
              <dt className="text-texto-suave">Unidades confirmadas</dt>
              <dd className="font-semibold">{detalle.unidades_confirmadas} de {detalle.unidades_requeridas}</dd>
            </div>
          </dl>
          {cancelar.isError && (
            <div className="mt-4"><MensajeError>{mensajeDeError(cancelar.error)}</MensajeError></div>
          )}
          {detalle.estado === 'abierta' && (
            <div className="mt-5 flex flex-wrap justify-end gap-2">
              {solicitudVigente(detalle, consulta.dataUpdatedAt) && (
                <Boton
                  variante="borde"
                  disabled={cancelar.isPending}
                  onClick={() => navegar(`/hospital/donantes?solicitud=${detalle.id}`)}
                >
                  Ver donantes <IconArrowRight size={14} />
                </Boton>
              )}
              <Boton
                variante="borde"
                disabled={cancelar.isPending}
                onClick={() => {
                  if (window.confirm('¿Cancelar esta solicitud? Quedará registrada en el historial.')) {
                    cancelar.mutate(detalle.id)
                  }
                }}
              >
                {cancelar.isPending ? 'Cancelando...' : 'Cancelar solicitud'}
              </Boton>
              <Boton
                variante="principal"
                disabled={cancelar.isPending}
                onClick={() => {
                  cancelar.reset()
                  setVentana({ modo: 'editar', id: detalle.id })
                }}
              >
                Editar solicitud
              </Boton>
            </div>
          )}
        </Ventana>
      )}
    </div>
  )
}

export default PaginaSolicitudes
