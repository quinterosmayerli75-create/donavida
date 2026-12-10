import { useState } from 'react'
import { IconHistory } from '@tabler/icons-react'
import { TablaHistorial } from '../../../compartido/maqueta'
import { Cargando, MensajeError, Tarjeta, Vacio } from '../../../compartido/ui'
import { mensajeDeError } from '../../../compartido/utilidades'
import { descargarCertificado } from '../api'
import { useHistorialDonante } from '../consultas'
import { filaHistorial, textoMl } from '../logica'

// Módulo 2: Donantes (Maya)
// La tabla "Historial de donaciones" del diseño con los datos de GET /donante/historial.
// "PDF" descarga el certificado con GET /donante/donaciones/{id}/certificado.
// Se usa en Inicio y en Historial.
function HistorialReal() {
  const historial = useHistorialDonante()
  const [errorDescarga, setErrorDescarga] = useState<string | null>(null)

  if (historial.isLoading) return <Cargando texto="Cargando historial..." />
  if (historial.isError) return <MensajeError>{mensajeDeError(historial.error)}</MensajeError>
  if (!historial.data) return null

  const donaciones = historial.data.donaciones

  if (donaciones.length === 0) {
    return (
      <Tarjeta titulo="Historial de donaciones" subtitulo="Registradas por cada hospital" icono={IconHistory}>
        <Vacio icono={IconHistory} titulo="Aún no tienes donaciones" texto='Tu primera donación te dará la insignia "Héroe nivel 1".' />
      </Tarjeta>
    )
  }

  async function descargar(indice: number) {
    setErrorDescarga(null)
    try {
      await descargarCertificado(donaciones[indice].id)
    } catch {
      setErrorDescarga('No se pudo descargar el certificado. Intenta de nuevo.')
    }
  }

  return (
    <div className="space-y-3">
      {errorDescarga && <MensajeError>{errorDescarga}</MensajeError>}
      <TablaHistorial filas={donaciones.map(filaHistorial)} totalMl={textoMl(historial.data.total_ml)} alDescargar={descargar} />
    </div>
  )
}

export default HistorialReal
