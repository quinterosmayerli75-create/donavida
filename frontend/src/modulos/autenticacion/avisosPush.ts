import { useCallback, useEffect, useState } from 'react'
import clienteApi from '../../api/cliente'

// Módulo 1 (Mayerli): avisos push (los que salen arriba de la pantalla aunque DonaVida esté cerrada).
// 1. Se registra el service worker (public/sw.js).
// 2. Con el permiso del usuario, el navegador crea una "suscripción" y la guardamos en el backend.
// 3. Cada aviso nuevo de la campanita el backend lo manda a esa suscripción.

export type EstadoAvisos = 'no-soportado' | 'bloqueado' | 'pendiente' | 'activo'

export function soportaAvisos(): boolean {
  return 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window
}

export async function registrarServiceWorker(): Promise<ServiceWorkerRegistration | null> {
  if (!soportaAvisos()) return null
  try {
    return await navigator.serviceWorker.register('/sw.js')
  } catch {
    return null
  }
}

export async function estadoAvisos(): Promise<EstadoAvisos> {
  if (!soportaAvisos()) return 'no-soportado'
  if (Notification.permission === 'denied') return 'bloqueado'
  const registro = await navigator.serviceWorker.getRegistration()
  const suscripcion = await registro?.pushManager.getSubscription()
  return Notification.permission === 'granted' && suscripcion ? 'activo' : 'pendiente'
}

// La clave del servidor llega en base64 "url" y el navegador la necesita en bytes
function claveEnBytes(base64: string): Uint8Array<ArrayBuffer> {
  const relleno = '='.repeat((4 - (base64.length % 4)) % 4)
  const texto = atob((base64 + relleno).replace(/-/g, '+').replace(/_/g, '/'))
  const bytes = new Uint8Array(new ArrayBuffer(texto.length))
  for (let i = 0; i < texto.length; i++) bytes[i] = texto.charCodeAt(i)
  return bytes
}

// Debe llamarse al tocar un botón: los navegadores solo piden permiso tras un clic del usuario
export async function activarAvisos(): Promise<EstadoAvisos> {
  const registro = await registrarServiceWorker()
  if (registro === null) return 'no-soportado'

  const permiso = await Notification.requestPermission()
  if (permiso === 'denied') return 'bloqueado'
  if (permiso !== 'granted') return 'pendiente'

  const { data } = await clienteApi.get<{ clave_publica: string | null }>('/notificaciones/push/clave')
  if (!data.clave_publica) throw new Error('El servidor todavía no tiene configurados los avisos push.')

  await navigator.serviceWorker.ready
  let suscripcion = await registro.pushManager.getSubscription()
  if (suscripcion === null) {
    try {
      suscripcion = await registro.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: claveEnBytes(data.clave_publica) })
    } catch (error) {
      // "Registration failed - push service error": el navegador no pudo conectarse a su servicio de avisos
      // (en Android es el de Google). Pasa en navegadores sin ese servicio o si algo lo bloquea en el celular.
      if (error instanceof DOMException && error.name === 'AbortError') {
        throw new Error(
          'Tu navegador no pudo activar los avisos. Usa Google Chrome actualizado, desactiva el ahorro de datos, VPN o bloqueador de anuncios y vuelve a intentar.',
        )
      }
      throw error
    }
  }

  await clienteApi.post('/notificaciones/push/suscripcion', suscripcion.toJSON())
  return 'activo'
}

// Al cerrar sesión: este dispositivo deja de recibir los avisos de esa cuenta
export async function desactivarAvisos(): Promise<void> {
  if (!soportaAvisos()) return
  const registro = await navigator.serviceWorker.getRegistration()
  const suscripcion = await registro?.pushManager.getSubscription()
  if (!suscripcion) return
  try {
    await clienteApi.delete('/notificaciones/push/suscripcion', { data: { endpoint: suscripcion.endpoint } })
  } finally {
    await suscripcion.unsubscribe()
  }
}

// Si el usuario ya dio permiso antes, se vuelve a enviar la suscripción al iniciar sesión
// (por ejemplo si cambió de cuenta en el mismo celular)
export async function renovarSuscripcion(): Promise<void> {
  if (!soportaAvisos() || Notification.permission !== 'granted') return
  try {
    await activarAvisos()
  } catch {
    // Si falla no se interrumpe nada: el usuario puede activarlos desde la campanita
  }
}

// Estado de los avisos en este dispositivo, para mostrar el botón "Activar avisos"
export function useAvisosPush() {
  const [estado, setEstado] = useState<EstadoAvisos | 'cargando'>('cargando')
  const [activando, setActivando] = useState(false)
  const [error, setError] = useState<string | null>(null)

  useEffect(() => {
    let vigente = true
    estadoAvisos().then((valor) => vigente && setEstado(valor))
    return () => {
      vigente = false
    }
  }, [])

  const activar = useCallback(async () => {
    setActivando(true)
    setError(null)
    try {
      const resultado = await activarAvisos()
      setEstado(resultado)
      // Edge y Chrome a veces no muestran la ventana del permiso: lo dejan como un ícono
      // pequeño en la barra de direcciones. Sin este mensaje, el botón parecería no hacer nada.
      if (resultado === 'pendiente') {
        setError(
          'Tu navegador no mostró la pregunta. Toca el candado o la campanita en la barra de direcciones (arriba, junto a la dirección), elige "Permitir" en Notificaciones y vuelve a tocar Activar.',
        )
      }
      if (resultado === 'bloqueado') {
        setError('Los avisos están bloqueados para esta página. Toca el candado junto a la dirección y cambia Notificaciones a "Permitir".')
      }
    } catch (causa) {
      setError(causa instanceof Error ? causa.message : 'No se pudieron activar los avisos.')
    } finally {
      setActivando(false)
    }
  }, [])

  return { estado, activando, error, activar }
}

// Sonido "tin" de dos notas, hecho con el navegador (no necesita archivo de audio)
export function sonarTin(): void {
  const Contexto = window.AudioContext ?? (window as unknown as { webkitAudioContext?: typeof AudioContext }).webkitAudioContext
  if (!Contexto) return
  const audio = new Contexto()
  const notas = [
    { frecuencia: 1318.5, inicio: 0 },
    { frecuencia: 1760, inicio: 0.13 },
  ]
  notas.forEach(({ frecuencia, inicio }) => {
    const oscilador = audio.createOscillator()
    const volumen = audio.createGain()
    oscilador.type = 'sine'
    oscilador.frequency.value = frecuencia
    const t = audio.currentTime + inicio
    volumen.gain.setValueAtTime(0.0001, t)
    volumen.gain.exponentialRampToValueAtTime(0.35, t + 0.01)
    volumen.gain.exponentialRampToValueAtTime(0.0001, t + 0.45)
    oscilador.connect(volumen).connect(audio.destination)
    oscilador.start(t)
    oscilador.stop(t + 0.5)
  })
  setTimeout(() => audio.close(), 800)
}
