import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { useState } from 'react'
import { IconArmchair, IconCalendarEvent, IconCircleCheck, IconNavigation } from '@tabler/icons-react'
import type { FilaCitaHospital } from '../../compartido/maqueta'
import { TablaCitasHospital } from '../../compartido/maqueta'
import { Boton, Cargando, Cifra, MensajeError, MensajeExito, Ventana } from '../../compartido/ui'
import { diaBolivia, fechaHora, hora, mensajeDeError } from '../../compartido/utilidades'
import { marcarAsistenciaHospital, obtenerCitasHospital, obtenerDonacionesHospital, registrarDonacionHospital, type CitaHospital, type EstadoAsistencia } from './api'

function PaginaCitas() {
  const consultas = useQueryClient()
  const citas = useQuery({ queryKey: ['hospital', 'citas'], queryFn: obtenerCitasHospital })
  const donaciones = useQuery({ queryKey: ['hospital', 'donaciones'], queryFn: obtenerDonacionesHospital })
  const [filtro, setFiltro] = useState('todos')
  const [seleccionada, setSeleccionada] = useState<CitaHospital | null>(null)
  const [errorAccion, setErrorAccion] = useState<string | null>(null)
  const invalidar = async () => {
    await Promise.all([
      consultas.invalidateQueries({ queryKey: ['hospital', 'citas'] }),
      consultas.invalidateQueries({ queryKey: ['hospital', 'donaciones'] }),
      consultas.invalidateQueries({ queryKey: ['hospital', 'indicadores'] }),
      consultas.invalidateQueries({ queryKey: ['admin', 'indicadores'] }),
    ])
  }
  const asistencia = useMutation({ mutationFn: ({ id, estado }: { id: number; estado: EstadoAsistencia }) => marcarAsistenciaHospital(id, estado), onSuccess: invalidar })
  const registrar = useMutation({ mutationFn: (cita: CitaHospital) => registrarDonacionHospital(cita.id), onSuccess: invalidar })

  if (citas.isLoading || donaciones.isLoading) return <Cargando />
  if (citas.error) return <MensajeError>{mensajeDeError(citas.error)}</MensajeError>
  if (donaciones.error) return <MensajeError>{mensajeDeError(donaciones.error)}</MensajeError>
  if (!citas.data || !donaciones.data) return null

  const hoy = diaBolivia()
  const deHoy = citas.data.filter((cita) => diaBolivia(cita.fecha_hora) === hoy)
  const donacionesDeHoy = donaciones.data.filter((donacion) => diaBolivia(donacion.fecha_donacion) === hoy).length
  const filas: FilaCitaHospital[] = citas.data.map((cita) => {
    const estado = cita.donacion ? 'Donó' : cita.estado === 'asistio' ? 'En triaje' : cita.estado === 'no_asistio' ? 'No asistió' : cita.estado === 'cancelada' ? 'Cancelada' : cita.estado === 'pendiente' ? 'Pendiente' : 'En camino'
    return {
      id: cita.id,
      estadoApi: cita.estado,
      origen: cita.solicitud?.motivo?.trim() || cita.campana?.nombre || `Cita ${cita.id}`,
      servicio: cita.campana?.lugar || cita.solicitud?.hospital?.razon_social || 'Solicitud de donación',
      grupo: cita.donante.tipo_sangre.codigo,
      donante: `${cita.donante.usuario.nombre} ${cita.donante.apellidos}`.trim(),
      detalleDonante: cita.donacion ? `${cita.donacion.volumen_ml} ml registrados` : fechaHora(cita.fecha_hora),
      hora: hora(cita.fecha_hora),
      estado,
    }
  })
  const confirmadasHoy = deHoy.filter((cita) => ['pendiente', 'confirmada'].includes(cita.estado)).length

  async function ejecutarAccion(fila: FilaCitaHospital) {
    const cita = citas.data?.find((registro) => registro.id === fila.id)
    if (!cita) return
    setErrorAccion(null)
    setSeleccionada(cita)
  }

  async function guardarAsistencia(estado: EstadoAsistencia) {
    if (!seleccionada) return
    setErrorAccion(null)
    try {
      await asistencia.mutateAsync({ id: seleccionada.id, estado })
      setSeleccionada(null)
    } catch (error) {
      setErrorAccion(mensajeDeError(error))
    }
  }

  return (
    <div className="space-y-[18px]">
      {errorAccion && <MensajeError>{errorAccion}</MensajeError>}
      {(asistencia.isSuccess || registrar.isSuccess) && <MensajeExito>Los datos de la cita se actualizaron.</MensajeExito>}
      <div className="grid grid-cols-1 gap-[18px] sm:grid-cols-2 xl:grid-cols-4">
        <Cifra titulo="Agendadas hoy" valor={confirmadasHoy} detalle="Citas pendientes o confirmadas" icono={IconCalendarEvent} color="#2563EB" />
        <Cifra titulo="En camino" valor={deHoy.filter((cita) => cita.estado === 'confirmada').length} detalle="Donantes con cita confirmada" icono={IconNavigation} color="#B45309" />
        <Cifra titulo="En sala" valor={deHoy.filter((cita) => cita.estado === 'asistio' && !cita.donacion).length} detalle="Asistencia registrada" icono={IconArmchair} />
        <Cifra titulo="Donaron" valor={donacionesDeHoy} detalle="Donaciones registradas hoy" icono={IconCircleCheck} color="#16A34A" />
      </div>
      <TablaCitasHospital titulo="Citas y donaciones" filas={filas} filtro={filtro} alFiltrar={setFiltro} alActuar={ejecutarAccion} />
      <p className="px-1 text-xs text-texto-suave">{donaciones.data.length} donaciones registradas por este hospital.</p>
      {seleccionada && <Ventana titulo={seleccionada.donacion ? 'Ficha de donación' : 'Registrar asistencia'} alCerrar={() => setSeleccionada(null)}>
        <p className="mb-4 text-sm text-texto-suave">{seleccionada.donante.usuario.nombre} · {fechaHora(seleccionada.fecha_hora)}</p>
        {seleccionada.donacion && <p className="mb-4 text-sm">Donación registrada: {seleccionada.donacion.volumen_ml} ml · {fechaHora(seleccionada.donacion.fecha_donacion)}</p>}
        {errorAccion && <MensajeError>{errorAccion}</MensajeError>}
        <div className="flex flex-wrap justify-end gap-2">
          {!seleccionada.donacion && seleccionada.estado !== 'asistio' && <Boton disabled={asistencia.isPending} onClick={() => guardarAsistencia('no_asistio')}>No asistió</Boton>}
          {!seleccionada.donacion && seleccionada.estado !== 'asistio' && <Boton variante="principal" disabled={asistencia.isPending} onClick={() => guardarAsistencia('asistio')}>Registrar asistencia</Boton>}
          {!seleccionada.donacion && seleccionada.estado === 'asistio' && <Boton variante="exito" disabled={registrar.isPending} onClick={async () => {
            try { await registrar.mutateAsync(seleccionada); setSeleccionada(null) } catch (error) { setErrorAccion(mensajeDeError(error)) }
          }}>Registrar donación</Boton>}
          {(seleccionada.donacion || seleccionada.estado === 'asistio') && <Boton type="button" onClick={() => setSeleccionada(null)}>Cerrar</Boton>}
        </div>
      </Ventana>}
      {registrar.isPending && <span className="sr-only">Guardando donación</span>}
    </div>
  )
}

export default PaginaCitas
