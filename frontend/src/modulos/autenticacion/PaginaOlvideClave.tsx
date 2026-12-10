import { useState, type FormEvent } from 'react'
import { Link } from 'react-router-dom'
import { IconArrowLeft, IconMail } from '@tabler/icons-react'
import { Boton, Campo, MensajeError, MensajeExito } from '../../compartido/ui'
import { mensajeDeError } from '../../compartido/utilidades'
import { pedirEnlaceRecuperacion } from './api'
import PanelBienvenida from './PanelBienvenida'

// Módulo 1 (Mayerli): pide el correo y la API manda el enlace para crear una contraseña nueva.
function PaginaOlvideClave() {
  const [email, setEmail] = useState('')
  const [enviado, setEnviado] = useState<string | null>(null)
  const [error, setError] = useState<string | null>(null)
  const [cargando, setCargando] = useState(false)

  async function enviar(evento: FormEvent) {
    evento.preventDefault()
    setError(null)
    setCargando(true)
    try {
      setEnviado(await pedirEnlaceRecuperacion(email.trim()))
    } catch (excepcion) {
      setError(mensajeDeError(excepcion))
    } finally {
      setCargando(false)
    }
  }

  return (
    <div className="flex min-h-screen">
      <PanelBienvenida titulo="¿Olvidaste tu contraseña?" texto="No pasa nada. Te mandamos un enlace a tu correo para que crees una nueva." />

      <div className="flex flex-1 items-center justify-center bg-white p-8">
        <form onSubmit={enviar} className="w-full max-w-[400px]">
          <h2 className="text-[26px] font-bold">Recuperar acceso</h2>
          <p className="mb-6 mt-1 text-texto-suave">Escribe el correo con el que te registraste.</p>

          {enviado ? (
            <MensajeExito>{enviado}</MensajeExito>
          ) : (
            <>
              <Campo
                etiqueta="Correo"
                type="email"
                icono={IconMail}
                placeholder="nombre@correo.com"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
                required
              />
              {error && (
                <div className="mt-4">
                  <MensajeError>{error}</MensajeError>
                </div>
              )}
              <Boton type="submit" variante="principal" disabled={cargando} className="mt-5 w-full !py-3.5 !text-[15px]">
                {cargando ? 'Enviando...' : 'Enviarme el enlace'}
              </Boton>
            </>
          )}

          <Link to="/login" className="mt-6 flex items-center justify-center gap-1.5 text-[13px] font-semibold text-marca">
            <IconArrowLeft size={16} />
            Volver a iniciar sesión
          </Link>
        </form>
      </div>
    </div>
  )
}

export default PaginaOlvideClave
