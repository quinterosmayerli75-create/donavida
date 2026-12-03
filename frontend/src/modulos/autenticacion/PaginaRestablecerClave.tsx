import { useState, type FormEvent } from 'react'
import { Link, useNavigate, useSearchParams } from 'react-router-dom'
import { IconArrowLeft, IconLock } from '@tabler/icons-react'
import { Boton, CampoClave, MensajeError, RequisitosClave } from '../../compartido/ui'
import { erroresDeValidacion, mensajeDeError } from '../../compartido/utilidades'
import { claveSegura } from '../../compartido/validaciones'
import { restablecerContrasena } from './api'
import PanelBienvenida from './PanelBienvenida'

// Módulo 1 (Mayerli): se abre desde el enlace del correo (?token=...&email=...).
// El donante elige su contraseña nueva y vuelve al login.
function PaginaRestablecerClave() {
  const [parametros] = useSearchParams()
  const navegar = useNavigate()
  const token = parametros.get('token') ?? ''
  const email = parametros.get('email') ?? ''
  const [clave, setClave] = useState('')
  const [confirmacion, setConfirmacion] = useState('')
  const [error, setError] = useState<string | null>(null)
  const [cargando, setCargando] = useState(false)

  const coinciden = confirmacion === '' || clave === confirmacion

  async function guardar(evento: FormEvent) {
    evento.preventDefault()
    setError(null)
    if (!claveSegura(clave)) return setError('La contraseña no cumple todos los requisitos.')
    if (clave !== confirmacion) return setError('Las contraseñas no coinciden.')

    setCargando(true)
    try {
      const mensaje = await restablecerContrasena({ token, email, password: clave, password_confirmation: confirmacion })
      // El login muestra este mensaje en verde
      navegar('/login', { replace: true, state: { mensaje } })
    } catch (excepcion) {
      setError(erroresDeValidacion(excepcion).password?.[0] ?? mensajeDeError(excepcion))
    } finally {
      setCargando(false)
    }
  }

  return (
    <div className="flex min-h-screen">
      <PanelBienvenida titulo="Una contraseña nueva" texto="Elige una contraseña segura que no uses en otras páginas." />

      <div className="flex flex-1 items-center justify-center bg-white p-8">
        <form onSubmit={guardar} className="w-full max-w-[400px]">
          <h2 className="text-[26px] font-bold">Crea tu contraseña</h2>
          <p className="mb-6 mt-1 text-texto-suave">{email || 'Enlace incompleto'}</p>

          {token === '' || email === '' ? (
            <MensajeError>El enlace está incompleto. Pide uno nuevo desde "Olvidé mi contraseña".</MensajeError>
          ) : (
            <>
              <div className="space-y-3.5">
                <div>
                  <CampoClave etiqueta="Contraseña nueva" icono={IconLock} obligatorio value={clave} onChange={(e) => setClave(e.target.value)} />
                  <RequisitosClave clave={clave} />
                </div>
                <CampoClave
                  etiqueta="Repite la contraseña"
                  icono={IconLock}
                  obligatorio
                  value={confirmacion}
                  onChange={(e) => setConfirmacion(e.target.value)}
                  error={coinciden ? undefined : 'Las contraseñas no coinciden.'}
                />
              </div>
              {error && (
                <div className="mt-4">
                  <MensajeError>{error}</MensajeError>
                </div>
              )}
              <Boton type="submit" variante="principal" disabled={cargando} className="mt-5 w-full !py-3.5 !text-[15px]">
                {cargando ? 'Guardando...' : 'Guardar contraseña'}
              </Boton>
            </>
          )}

          <Link to="/olvide-contrasena" className="mt-6 flex items-center justify-center gap-1.5 text-[13px] font-semibold text-marca">
            <IconArrowLeft size={16} />
            Pedir otro enlace
          </Link>
        </form>
      </div>
    </div>
  )
}

export default PaginaRestablecerClave
