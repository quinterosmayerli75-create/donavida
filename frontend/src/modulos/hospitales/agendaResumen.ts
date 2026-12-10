import type { EstadoCitaHospital, FilaCitaHospital } from '../../compartido/maqueta'
import { diaBolivia, hora } from '../../compartido/utilidades'
import type { CitaHospital } from './api'

const estadoAgenda: Record<CitaHospital['estado'], EstadoCitaHospital> = {
  pendiente: 'Pendiente',
  confirmada: 'Confirmada',
  asistio: 'Asistió',
  no_asistio: 'No asistió',
  cancelada: 'Cancelada',
}

export function resumenAgendaHospital(citas: CitaHospital[], hoy: string) {
  const eventos = citas.flatMap((cita) => {
    const citaHoy = diaBolivia(cita.fecha_hora) === hoy
    const donacion = cita.donacion?.estado === 'valida' && diaBolivia(cita.donacion.fecha_donacion) === hoy
      ? cita.donacion
      : null

    if (!citaHoy && !donacion) return []

    const fecha = donacion?.fecha_donacion ?? cita.fecha_hora
    const fila: FilaCitaHospital = {
      id: cita.id,
      origen: cita.solicitud?.motivo || cita.campana?.nombre || 'Cita de donación',
      servicio: cita.campana ? 'Campaña' : 'Solicitud',
      grupo: cita.solicitud?.tipo_sangre.codigo ?? cita.donante.tipo_sangre.codigo,
      donante: `${cita.donante.usuario.nombre} ${cita.donante.apellidos}`,
      detalleDonante: donacion ? `${donacion.volumen_ml} ml` : '',
      hora: hora(fecha),
      estado: donacion ? 'Donó' : estadoAgenda[cita.estado],
    }

    return [{
      fecha: Date.parse(fecha),
      citaAgendada: citaHoy && cita.estado !== 'cancelada',
      donacionValida: donacion !== null,
      fila,
    }]
  })

  return {
    citas: eventos.filter((evento) => evento.citaAgendada).length,
    donaciones: eventos.filter((evento) => evento.donacionValida).length,
    filas: eventos.sort((primero, segundo) => primero.fecha - segundo.fecha).map((evento) => evento.fila),
  }
}
