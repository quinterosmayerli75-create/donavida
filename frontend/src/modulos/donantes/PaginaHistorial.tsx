import { IconCalendarCheck, IconCalendarTime, IconDroplet, IconHeart } from '@tabler/icons-react'
import { Cifra, Etiqueta } from '../../compartido/ui'
import HistorialReal from './componentes/HistorialReal'
import { useHistorialDonante, usePuedoDonar } from './consultas'
import { diasDesde, fechaSinHora, textoMl } from './logica'

// Donante › Historial
// GET /donante/historial (donaciones, total e insignia "Héroe nivel X") y GET /donante/puedo-donar (regla de los 3 meses).
function PaginaHistorial() {
  const historial = useHistorialDonante()
  const puedoDonar = usePuedoDonar()

  const datos = historial.data
  const estado = puedoDonar.data
  const primera = datos?.donaciones.filter((d) => d.estado === 'valida').at(-1)

  // Texto de la insignia: "Corazón solidario · faltan 2 para el nivel 3"
  let detalleInsignia = 'Dona para ganar tu primera insignia'
  if (datos && datos.insignia.nivel > 0) {
    detalleInsignia = datos.insignia.nombre ?? ''
    if (datos.insignia.siguiente_nivel_en !== null) {
      detalleInsignia += ` · faltan ${datos.insignia.siguiente_nivel_en} para el nivel ${datos.insignia.nivel + 1}`
    }
  }

  let proxima = { valor: '—', detalle: '', color: '#16A34A', icono: IconCalendarCheck }
  if (estado?.puede_donar) {
    proxima = {
      valor: 'Ya puedes',
      detalle: estado.fecha_ultima_donacion
        ? `Pasaron ${diasDesde(estado.fecha_ultima_donacion)} días desde tu última donación`
        : 'Aún no tienes donaciones registradas',
      color: '#16A34A',
      icono: IconCalendarCheck,
    }
  } else if (estado?.proxima_fecha_para_donar) {
    proxima = {
      valor: fechaSinHora(estado.proxima_fecha_para_donar),
      detalle: `Faltan ${estado.dias_restantes} días (cada ${estado.meses_entre_donaciones} meses)`,
      color: '#B45309',
      icono: IconCalendarTime,
    }
  }

  return (
    <div className="space-y-[18px]">
      <div className="grid grid-cols-1 gap-[18px] sm:grid-cols-3">
        <Cifra
          titulo="Donaciones"
          valor={datos?.total_donaciones ?? '—'}
          extra={datos && datos.insignia.nivel > 0 && <Etiqueta tono="urgente">{datos.insignia.titulo}</Etiqueta>}
          detalle={primera ? `Desde ${new Date(primera.fecha_donacion).getFullYear()} · ${detalleInsignia}` : detalleInsignia}
          icono={IconDroplet}
        />
        <Cifra titulo="Total donado" valor={datos ? textoMl(datos.total_ml) : '—'} detalle={datos?.donaciones.some((d) => d.tipo === 'plaquetas') ? 'Sangre y plaquetas' : 'Sangre total'}
          icono={IconHeart} />
        <Cifra titulo="Próxima fecha" valor={proxima.valor} detalle={proxima.detalle} icono={proxima.icono} color={proxima.color} />
      </div>
      <HistorialReal />
    </div>
  )
}

export default PaginaHistorial
