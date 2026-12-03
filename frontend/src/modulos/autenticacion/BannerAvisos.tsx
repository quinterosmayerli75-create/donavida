import { useState } from 'react'
import { IconBellRinging, IconX } from '@tabler/icons-react'
import { useAvisosPush } from './avisosPush'

const CLAVE_CERRADO = 'donavida-banner-avisos-cerrado'

// Módulo 1 (Mayerli): franja que invita al donante a activar los avisos push.
// Solo aparece si todavía no los activó y no la cerró antes.
function BannerAvisos() {
  const avisos = useAvisosPush()
  const [cerrado, setCerrado] = useState(() => localStorage.getItem(CLAVE_CERRADO) === '1')

  if (cerrado || avisos.estado !== 'pendiente') return null

  function cerrar() {
    localStorage.setItem(CLAVE_CERRADO, '1')
    setCerrado(true)
  }

  return (
    <div className="mb-5 flex items-center gap-3 rounded-2xl border border-marca/20 bg-marca-suave px-4 py-3">
      <span className="grid h-9 w-9 flex-none place-items-center rounded-full bg-marca text-white">
        <IconBellRinging size={18} />
      </span>
      <div className="flex-1">
        <b className="block text-[13px] text-marca-oscuro">Entérate al instante cuando alguien necesite tu sangre</b>
        <small className="text-xs text-texto-suave">
          {avisos.error ?? 'Activa los avisos y te llegarán con sonido, aunque DonaVida esté cerrada.'}
        </small>
      </div>
      <button
        onClick={avisos.activar}
        disabled={avisos.activando}
        className="rounded-full bg-marca px-4 py-2 text-xs font-semibold text-white disabled:opacity-60"
      >
        {avisos.activando ? 'Activando...' : 'Activar avisos'}
      </button>
      <button onClick={cerrar} className="text-texto-suave hover:text-marca" aria-label="Cerrar">
        <IconX size={16} />
      </button>
    </div>
  )
}

export default BannerAvisos
