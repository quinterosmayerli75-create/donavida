import { useQuery } from '@tanstack/react-query'
import { IconAlertTriangle, IconChartBar, IconChartPie, IconCircleCheck, IconClock, IconDownload, IconDroplet, IconUserPlus } from '@tabler/icons-react'
import { BarrasGrupo } from '../../compartido/graficos'
import { Fila } from '../../compartido/maqueta'
import { Boton, Cargando, Cifra, Etiqueta, MensajeError, Tarjeta } from '../../compartido/ui'
import { mensajeDeError } from '../../compartido/utilidades'
import { obtenerIndicadoresHospital } from './api'

function PaginaReportesHospital() {
  const consulta = useQuery({ queryKey: ['hospital', 'indicadores'], queryFn: obtenerIndicadoresHospital })

  if (consulta.isLoading) return <Cargando />
  if (consulta.error) return <MensajeError>{mensajeDeError(consulta.error)}</MensajeError>
  if (!consulta.data) return null

  const datos = consulta.data
  const solicitudes = datos.solicitudes_por_estado
  const totalSolicitudes = solicitudes.abierta + solicitudes.cubierta + solicitudes.cerrada + solicitudes.cancelada
  const atendidas = solicitudes.cubierta + solicitudes.cerrada
  const porcentaje = totalSolicitudes ? Math.round((atendidas / totalSolicitudes) * 100) : null
  const faltan = datos.donaciones_por_tipo_sangre.filter((grupo) => grupo.tipo_sangre.includes('-') && grupo.total === 0).map((grupo) => grupo.tipo_sangre.replace('-', '−'))

  return (
    <div className="space-y-[18px]">
      <div className="grid grid-cols-1 gap-[18px] sm:grid-cols-2 xl:grid-cols-4">
        <Cifra titulo="Solicitudes" valor={totalSolicitudes} detalle="Registradas por el hospital" icono={IconDroplet} />
        <Cifra titulo="Atendidas" valor={atendidas} extra={porcentaje !== null && <Etiqueta tono="exito">{porcentaje}%</Etiqueta>} detalle="Cubiertas o cerradas" icono={IconCircleCheck} color="#16A34A" />
        <Cifra titulo="Tiempo de respuesta" valor="—" detalle="Dato no disponible" icono={IconClock} color="#2563EB" />
        <Cifra titulo="Donaciones" valor={datos.donaciones_validas} detalle={`${datos.volumen_total_ml.toLocaleString('es-BO')} ml recibidos`} icono={IconUserPlus} />
      </div>

      <div className="grid grid-cols-1 gap-[18px] lg:grid-cols-[1.3fr_1fr]">
        <Tarjeta titulo="Donaciones por grupo sanguíneo" subtitulo="Donaciones válidas registradas" icono={IconChartBar} extra={<Boton variante="borde" pequeno onClick={() => window.print()}><IconDownload size={14} /> Imprimir</Boton>}>
          <BarrasGrupo datos={datos.donaciones_por_tipo_sangre} />
          {faltan.length > 0 && <div className="mt-[18px] flex items-center gap-2.5 rounded-xl bg-marca-suave px-3.5 py-3 text-[13px] text-marca-oscuro">
            <IconAlertTriangle size={18} /><span><b>Faltan {faltan.join(', ')}.</b> Conviene hacer una campaña.</span>
          </div>}
        </Tarjeta>

        <Tarjeta titulo="Solicitudes por estado" icono={IconChartPie}>
          {[
            ['Abiertas', solicitudes.abierta, '#2563EB'],
            ['Cubiertas', solicitudes.cubierta, '#16A34A'],
            ['Cerradas', solicitudes.cerrada, '#6B7280'],
            ['Canceladas', solicitudes.cancelada, '#9CA3AF'],
          ].map(([texto, total, color]) => <Fila key={texto}>
            <span className="h-3 w-3 rounded" style={{ background: color }} />
            <span className="flex-1 font-medium">{texto}</span><b>{total}</b>
          </Fila>)}
          <div className="mt-4 border-t border-borde pt-3 text-xs text-texto-suave">Unidades confirmadas: {datos.unidades_confirmadas}</div>
        </Tarjeta>
      </div>
    </div>
  )
}

export default PaginaReportesHospital
