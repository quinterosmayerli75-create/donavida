import { useState, type FormEvent } from 'react'
import { useMutation, useQuery } from '@tanstack/react-query'
import { Boton, Campo, Cargando, MensajeError, Selector, Ventana } from '../../compartido/ui'
import { diaBolivia, erroresDeValidacion, mensajeDeError } from '../../compartido/utilidades'
import { obtenerTiposSangre } from '../autenticacion/api'
import {
  actualizarSolicitudHospital,
  prioridadesSolicitud,
  publicarSolicitudHospital,
  type DatosSolicitudHospital,
  type Prioridad,
  type SolicitudHospital,
} from './api'

const desfaseBolivia = '-04:00'
const relojBolivia = new Intl.DateTimeFormat('en-GB', {
  timeZone: 'America/La_Paz',
  hour: '2-digit',
  minute: '2-digit',
  hourCycle: 'h23',
})

function fechaParaCampo(fecha: string): string {
  return `${diaBolivia(fecha)}T${relojBolivia.format(new Date(fecha))}`
}

function VentanaSolicitud({
  solicitud,
  alCerrar,
  alGuardar,
}: {
  solicitud?: SolicitudHospital
  alCerrar: () => void
  alGuardar: (mensaje: string) => Promise<void>
}) {
  const [inicial] = useState<DatosSolicitudHospital>(() => ({
    tipo_sangre_id: solicitud?.tipo_sangre.id ?? 0,
    unidades_requeridas: solicitud?.unidades_requeridas ?? 1,
    prioridad: solicitud?.prioridad ?? 'alta',
    motivo: solicitud?.motivo ?? null,
    fecha_limite: solicitud ? fechaParaCampo(solicitud.fecha_limite) : '',
  }))
  const tipos = useQuery({ queryKey: ['tipos-sangre'], queryFn: obtenerTiposSangre })
  const guardar = useMutation({
    mutationFn: async (datos: DatosSolicitudHospital) => {
      if (solicitud) {
        const anteriores = {
          ...inicial,
          motivo: inicial.motivo?.trim() || null,
          fecha_limite: inicial.fecha_limite + desfaseBolivia,
        }
        const cambios: Partial<DatosSolicitudHospital> = Object.fromEntries(
          Object.entries(datos).filter(([campo, valor]) => valor !== anteriores[campo as keyof DatosSolicitudHospital]),
        )
        await actualizarSolicitudHospital(solicitud.id, cambios)
        return 'Solicitud actualizada.'
      }

      const avisos = await publicarSolicitudHospital(datos)
      return `Solicitud publicada con ${avisos} ${avisos === 1 ? 'aviso' : 'avisos'}.`
    },
    onSuccess: alGuardar,
  })
  const errores = erroresDeValidacion(guardar.error)

  function cerrar() {
    if (!guardar.isPending) alCerrar()
  }

  function enviar(evento: FormEvent<HTMLFormElement>) {
    evento.preventDefault()
    if (guardar.isPending) return

    const campos = new FormData(evento.currentTarget)
    guardar.mutate({
      tipo_sangre_id: Number(campos.get('tipo_sangre_id')),
      unidades_requeridas: Number(campos.get('unidades_requeridas')),
      prioridad: campos.get('prioridad') as Prioridad,
      motivo: String(campos.get('motivo') ?? '').trim() || null,
      fecha_limite: String(campos.get('fecha_limite')) + desfaseBolivia,
    })
  }

  return (
    <Ventana titulo={solicitud ? 'Editar solicitud' : 'Nueva solicitud'} alCerrar={cerrar}>
      {tipos.isPending && <Cargando texto="Cargando grupos sanguíneos..." />}
      {tipos.isError && !tipos.data && <MensajeError>{mensajeDeError(tipos.error)}</MensajeError>}
      {tipos.data && (
        <form onSubmit={enviar} onChange={() => guardar.isError && guardar.reset()} className="space-y-4">
          <fieldset disabled={guardar.isPending} className="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
            <Selector
              etiqueta="Grupo sanguíneo"
              name="tipo_sangre_id"
              defaultValue={inicial.tipo_sangre_id || ''}
              error={errores.tipo_sangre_id?.[0]}
              obligatorio
            >
              <option value="">Elige el grupo</option>
              {tipos.data.map((tipo) => (
                <option key={tipo.id} value={tipo.id}>{tipo.codigo.replace('-', '−')}</option>
              ))}
            </Selector>
            <Campo
              etiqueta="Unidades requeridas"
              name="unidades_requeridas"
              type="number"
              inputMode="numeric"
              min={1}
              max={65535}
              step={1}
              defaultValue={inicial.unidades_requeridas}
              error={errores.unidades_requeridas?.[0]}
              obligatorio
            />
            <Selector
              etiqueta="Prioridad"
              name="prioridad"
              defaultValue={inicial.prioridad}
              error={errores.prioridad?.[0]}
              obligatorio
            >
              {Object.entries(prioridadesSolicitud).map(([valor, etiqueta]) => (
                <option key={valor} value={valor}>{etiqueta}</option>
              ))}
            </Selector>
            <Campo
              etiqueta="Fecha límite"
              name="fecha_limite"
              type="datetime-local"
              defaultValue={inicial.fecha_limite}
              error={errores.fecha_limite?.[0]}
              ayuda="Hora de Bolivia"
              obligatorio
            />
            <label className="block sm:col-span-2">
              <span className="mb-1.5 block text-xs font-semibold text-texto">Motivo</span>
              <textarea
                name="motivo"
                rows={3}
                defaultValue={inicial.motivo ?? ''}
                maxLength={16000}
                className={`w-full rounded-xl border bg-[#f7f7fb] px-3.5 py-2.5 text-sm outline-none focus:border-marca focus:bg-white ${errores.motivo ? 'border-marca' : 'border-borde'}`}
              />
              {errores.motivo && <span className="mt-1 block text-xs text-marca">{errores.motivo[0]}</span>}
            </label>
          </fieldset>
          {guardar.isError && Object.keys(errores).length === 0 && (
            <MensajeError>{mensajeDeError(guardar.error)}</MensajeError>
          )}
          <div className="flex justify-end gap-2">
            <Boton type="button" variante="borde" onClick={cerrar} disabled={guardar.isPending}>Volver</Boton>
            <Boton type="submit" variante="principal" disabled={guardar.isPending}>
              {guardar.isPending ? 'Guardando...' : solicitud ? 'Guardar cambios' : 'Publicar solicitud'}
            </Boton>
          </div>
        </form>
      )}
    </Ventana>
  )
}

export default VentanaSolicitud
