import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { useMemo, useState } from 'react'
import type { FormEvent } from 'react'
import type { CampanaTarjeta } from '../../compartido/maqueta'
import { TarjetasCampanas } from '../../compartido/maqueta'
import { Boton, Cargando, Campo, MensajeError, MensajeExito, Selector, Ventana } from '../../compartido/ui'
import { fechaCorta, hora, mensajeDeError } from '../../compartido/utilidades'
import { actualizarCampanaHospital, cancelarCampanaHospital, crearCampanaHospital, obtenerCampanasHospital, type CampanaHospital, type DatosCampana } from './api'

const formularioVacio: DatosCampana = { nombre: '', descripcion: '', lugar: '', fecha: '', hora_inicio: '08:00', hora_fin: '13:00', cupos: 20 }

function horarioLocal(fechaUtc: string, horaUtc: string) {
  const origen = new Date(fechaUtc)
  const horaParts = horaUtc.split(':').map(Number)
  origen.setUTCHours(horaParts[0] ?? 0, horaParts[1] ?? 0, 0, 0)
  const partes = new Intl.DateTimeFormat('en-CA', {
    timeZone: 'America/La_Paz', year: 'numeric', month: '2-digit', day: '2-digit',
    hour: '2-digit', minute: '2-digit', hourCycle: 'h23',
  }).formatToParts(origen)
  const valor = (tipo: string) => partes.find((parte) => parte.type === tipo)?.value ?? ''
  return { fecha: `${valor('year')}-${valor('month')}-${valor('day')}`, hora: `${valor('hour')}:${valor('minute')}` }
}

function horarioUtc(fecha: string, hora: string) {
  const instante = new Date(`${fecha}T${hora}:00-04:00`)
  return { fecha: instante.toISOString().slice(0, 10), hora: instante.toISOString().slice(11, 16) }
}

function PaginaCampanasHospital() {
  const consultas = useQueryClient()
  const campanas = useQuery({ queryKey: ['hospital', 'campanas'], queryFn: obtenerCampanasHospital })
  const [seleccionada, setSeleccionada] = useState<CampanaHospital | null>(null)
  const [modalAbierto, setModalAbierto] = useState(false)
  const [formulario, setFormulario] = useState<DatosCampana>(formularioVacio)
  const [errorAccion, setErrorAccion] = useState<string | null>(null)
  const guardar = useMutation({
    mutationFn: (datos: DatosCampana) => seleccionada ? actualizarCampanaHospital(seleccionada.id, datos) : crearCampanaHospital(datos),
    onSuccess: async () => { await consultas.invalidateQueries({ queryKey: ['hospital', 'campanas'] }); setSeleccionada(null); setModalAbierto(false); setErrorAccion(null) },
  })
  const cancelar = useMutation({
    mutationFn: cancelarCampanaHospital,
    onSuccess: async () => { await consultas.invalidateQueries({ queryKey: ['hospital', 'campanas'] }); setSeleccionada(null); setModalAbierto(false); setErrorAccion(null) },
  })

  const tarjetas = useMemo<CampanaTarjeta[]>(() => (campanas.data ?? []).filter((campana) => campana.estado !== 'cancelada' && campana.estado !== 'finalizada').map((campana) => {
    const fechaLocal = new Intl.DateTimeFormat('es-BO', { timeZone: 'America/La_Paz', month: 'short', day: '2-digit' }).formatToParts(new Date(campana.inicio_utc))
    const dia = fechaLocal.find((parte) => parte.type === 'day')?.value ?? ''
    const mes = (fechaLocal.find((parte) => parte.type === 'month')?.value ?? '').replace('.', '').toUpperCase()
    return { id: campana.id, mes, dia, nombre: campana.nombre, lugar: campana.lugar, hospital: 'Mi hospital', horario: `${hora(campana.inicio_utc)} – ${hora(campana.fin_utc)}`, inscritos: campana.cupos_ocupados, cupos: campana.cupos }
  }), [campanas.data])

  if (campanas.isLoading) return <Cargando />
  if (campanas.error) return <MensajeError>{mensajeDeError(campanas.error)}</MensajeError>

  function abrirFormulario(campana?: CampanaHospital) {
    setErrorAccion(null)
    setSeleccionada(campana ?? null)
    setModalAbierto(true)
    setFormulario(campana ? {
      nombre: campana.nombre, descripcion: campana.descripcion, lugar: campana.lugar,
      latitud: campana.latitud === null ? null : Number(campana.latitud),
      longitud: campana.longitud === null ? null : Number(campana.longitud),
      fecha: horarioLocal(campana.inicio_utc, campana.hora_inicio).fecha,
      hora_inicio: horarioLocal(campana.inicio_utc, campana.hora_inicio).hora,
      hora_fin: horarioLocal(campana.fin_utc, campana.hora_fin).hora,
      cupos: campana.cupos,
    } : formularioVacio)
  }

  async function guardarCambios(evento: FormEvent<HTMLFormElement>) {
    evento.preventDefault()
    setErrorAccion(null)
    const inicio = horarioUtc(formulario.fecha, formulario.hora_inicio)
    const fin = horarioUtc(formulario.fecha, formulario.hora_fin)
    if (fin.fecha !== inicio.fecha) {
      setErrorAccion('La hora de fin debe quedar en la misma fecha local que el inicio.')
      return
    }
    try { await guardar.mutateAsync({ ...formulario, fecha: inicio.fecha, hora_inicio: inicio.hora, hora_fin: fin.hora }) } catch (error) { setErrorAccion(mensajeDeError(error)) }
  }

  async function cancelarSeleccionada() {
    if (!seleccionada) return
    setErrorAccion(null)
    try { await cancelar.mutateAsync(seleccionada.id) } catch (error) { setErrorAccion(mensajeDeError(error)) }
  }

  return (
    <div className="space-y-[18px]">
      {guardar.isSuccess && <MensajeExito>La campaña se guardó correctamente.</MensajeExito>}
      {cancelar.isSuccess && <MensajeExito>La campaña se canceló.</MensajeExito>}
      <div className="flex justify-end"><Boton variante="principal" onClick={() => abrirFormulario()}>Crear campaña</Boton></div>
      {tarjetas.length ? <TarjetasCampanas campanas={tarjetas} modo="hospital" alPulsar={(tarjeta) => {
        const campana = campanas.data?.find((registro) => registro.id === tarjeta.id)
        if (campana) abrirFormulario(campana)
      }} /> : <p className="rounded-2xl border border-borde bg-white p-6 text-sm text-texto-suave">No tienes campañas activas. Crea una para comenzar.</p>}
      {modalAbierto && <Ventana titulo={seleccionada ? 'Editar campaña' : 'Nueva campaña'} alCerrar={() => setModalAbierto(false)}>
        {errorAccion && <MensajeError>{errorAccion}</MensajeError>}
        <form className="mt-4 space-y-3" onSubmit={guardarCambios}>
          <Campo etiqueta="Nombre" obligatorio value={formulario.nombre} maxLength={150} onChange={(e) => setFormulario({ ...formulario, nombre: e.target.value })} />
          <Campo etiqueta="Lugar" obligatorio value={formulario.lugar} maxLength={200} onChange={(e) => setFormulario({ ...formulario, lugar: e.target.value })} />
          <Campo etiqueta="Descripción" value={formulario.descripcion ?? ''} onChange={(e) => setFormulario({ ...formulario, descripcion: e.target.value })} />
          <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <Campo etiqueta="Fecha" type="date" obligatorio value={formulario.fecha} onChange={(e) => setFormulario({ ...formulario, fecha: e.target.value })} />
            <Campo etiqueta="Cupos" type="number" min={1} max={65535} obligatorio value={formulario.cupos} onChange={(e) => setFormulario({ ...formulario, cupos: Number(e.target.value) })} />
            <Campo etiqueta="Hora de inicio" type="time" obligatorio value={formulario.hora_inicio} onChange={(e) => setFormulario({ ...formulario, hora_inicio: e.target.value })} />
            <Campo etiqueta="Hora de fin" type="time" obligatorio value={formulario.hora_fin} onChange={(e) => setFormulario({ ...formulario, hora_fin: e.target.value })} />
          </div>
          {seleccionada && <Selector etiqueta="Estado" value={formulario.estado ?? seleccionada.estado} onChange={(e) => setFormulario({ ...formulario, estado: e.target.value as DatosCampana['estado'] })}>
            <option value="programada">Programada</option><option value="en_curso">En curso</option><option value="finalizada">Finalizada</option>
          </Selector>}
          {seleccionada && <p className="text-xs text-texto-suave">{seleccionada.cupos_ocupados} inscritos · {seleccionada.cupos_disponibles} cupos disponibles · {fechaCorta(seleccionada.inicio_utc)}</p>}
          <div className="flex justify-between gap-2 pt-2">
            {seleccionada && seleccionada.estado === 'programada' && <Boton type="button" disabled={cancelar.isPending} onClick={cancelarSeleccionada}>Cancelar campaña</Boton>}
            <span className="flex-1" />
            <Boton type="button" onClick={() => setModalAbierto(false)}>Cerrar</Boton>
            <Boton type="submit" variante="principal" disabled={guardar.isPending}>{guardar.isPending ? 'Guardando…' : 'Guardar'}</Boton>
          </div>
        </form>
      </Ventana>}
    </div>
  )
}

export default PaginaCampanasHospital
