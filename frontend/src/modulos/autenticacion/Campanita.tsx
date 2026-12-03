import { useEffect, useRef, useState } from 'react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { IconBell, IconBellOff, IconBellRinging } from '@tabler/icons-react'
import { haceCuanto } from '../../compartido/utilidades'
import * as api from './api'
import { renovarSuscripcion, sonarTin, useAvisosPush } from './avisosPush'

// Módulo 1 (Mayerli): campanita de avisos con el globito de no leídas.
// Los avisos llegan al momento por push (service worker); además pregunta a la API cada 30 segundos
// por si el navegador no permite avisos push.
function Campanita() {
  const clienteConsultas = useQueryClient()
  const [abierta, setAbierta] = useState(false)
  const contenedor = useRef<HTMLDivElement>(null)
  const avisos = useAvisosPush()
  // Para no sonar dos veces el "tin" por el mismo aviso (push + consulta cada 30 s)
  const ultimoTin = useRef(0)
  const cantidadAnterior = useRef<number | null>(null)

  const noLeidas = useQuery({ queryKey: ['notificaciones', 'no-leidas'], queryFn: api.contarNoLeidas, refetchInterval: 30000 })
  const lista = useQuery({ queryKey: ['notificaciones', 'lista'], queryFn: api.listarNotificaciones, enabled: abierta })

  const actualizar = () => clienteConsultas.invalidateQueries({ queryKey: ['notificaciones'] })
  const leerUna = useMutation({ mutationFn: api.marcarLeida, onSuccess: actualizar })
  const leerTodas = useMutation({ mutationFn: api.marcarTodasLeidas, onSuccess: actualizar })

  // Si el usuario ya había dado permiso, se vuelve a guardar este dispositivo para su cuenta
  useEffect(() => {
    renovarSuscripcion()
  }, [])

  // Aviso push recibido con DonaVida abierta: suena el "tin" y se actualiza todo al momento
  useEffect(() => {
    if (!('serviceWorker' in navigator)) return
    function alRecibir(evento: MessageEvent) {
      if (evento.data?.tipo !== 'aviso-nuevo') return
      ultimoTin.current = Date.now()
      sonarTin()
      clienteConsultas.invalidateQueries({ queryKey: ['notificaciones'] })
      clienteConsultas.invalidateQueries({ queryKey: ['donante', 'solicitudes'] })
    }
    navigator.serviceWorker.addEventListener('message', alRecibir)
    return () => navigator.serviceWorker.removeEventListener('message', alRecibir)
  }, [clienteConsultas])

  // Sin push: si el número de no leídas sube entre una consulta y otra, también suena
  useEffect(() => {
    if (noLeidas.data === undefined) return
    const anterior = cantidadAnterior.current
    cantidadAnterior.current = noLeidas.data
    if (anterior !== null && noLeidas.data > anterior && Date.now() - ultimoTin.current > 60000) {
      ultimoTin.current = Date.now()
      sonarTin()
    }
  }, [noLeidas.data])

  // Cerrar el panel al hacer clic fuera de él
  useEffect(() => {
    function alHacerClic(evento: MouseEvent) {
      if (contenedor.current && !contenedor.current.contains(evento.target as Node)) setAbierta(false)
    }
    document.addEventListener('mousedown', alHacerClic)
    return () => document.removeEventListener('mousedown', alHacerClic)
  }, [])

  const cantidad = noLeidas.data ?? 0

  return (
    <div className="relative" ref={contenedor}>
      <button
        onClick={() => setAbierta(!abierta)}
        className="relative grid h-10 w-10 place-items-center rounded-full border border-borde text-texto hover:bg-fondo"
        aria-label="Notificaciones"
      >
        <IconBell size={19} />
        {cantidad > 0 && (
          <span className="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full border-2 border-white bg-marca px-1 text-[10px] font-bold text-white">
            {cantidad > 9 ? '9+' : cantidad}
          </span>
        )}
      </button>

      {abierta && (
        <div className="absolute right-0 top-12 z-[900] w-80 overflow-hidden rounded-2xl border border-borde bg-white shadow-xl">
          <div className="flex items-center justify-between border-b border-borde px-4 py-3">
            <b>Notificaciones</b>
            {cantidad > 0 && (
              <button onClick={() => leerTodas.mutate()} className="text-xs font-semibold text-marca">
                Marcar todas como leídas
              </button>
            )}
          </div>
          {avisos.estado !== 'cargando' && avisos.estado !== 'activo' && (
            <div className="flex items-center gap-3 border-b border-borde bg-fondo px-4 py-3">
              <IconBellRinging size={20} className="flex-none text-marca" />
              <div className="flex-1 text-xs">
                <b className="block text-[13px]">Avisos en este dispositivo</b>
                {avisos.estado === 'pendiente' && <span className="text-texto-suave">Te avisamos al instante, aunque DonaVida esté cerrada.</span>}
                {avisos.estado === 'bloqueado' && <span className="text-texto-suave">Los bloqueaste. Actívalos en el candado de la barra de direcciones.</span>}
                {avisos.estado === 'no-soportado' && <span className="text-texto-suave">Este navegador no permite avisos. En iPhone, agrega DonaVida a la pantalla de inicio.</span>}
                {avisos.error && <span className="mt-1 block text-marca">{avisos.error}</span>}
              </div>
              {avisos.estado === 'pendiente' && (
                <button onClick={avisos.activar} disabled={avisos.activando} className="rounded-full bg-marca px-3 py-1.5 text-xs font-semibold text-white disabled:opacity-60">
                  {avisos.activando ? 'Activando...' : 'Activar'}
                </button>
              )}
            </div>
          )}
          <div className="max-h-96 overflow-y-auto">
            {lista.isLoading && <p className="p-4 text-texto-suave">Cargando...</p>}
            {lista.data?.length === 0 && (
              <div className="flex flex-col items-center gap-2 p-8 text-texto-suave">
                <IconBellOff size={26} />
                No tienes avisos todavía
              </div>
            )}
            {lista.data?.map((aviso) => (
              <button
                key={aviso.id}
                onClick={() => !aviso.leida && leerUna.mutate(aviso.id)}
                className={`flex w-full gap-3 border-b border-borde px-4 py-3 text-left last:border-b-0 hover:bg-fondo ${aviso.leida ? '' : 'bg-marca-suave/50'}`}
              >
                <span className={`mt-1.5 h-2 w-2 flex-none rounded-full ${aviso.leida ? 'bg-transparent' : 'bg-marca'}`} />
                <span>
                  <b className="block text-[13px]">{aviso.titulo}</b>
                  <span className="block text-xs text-texto-suave">{aviso.mensaje}</span>
                  <span className="mt-1 block text-[11px] text-texto-suave">{haceCuanto(aviso.created_at)}</span>
                </span>
              </button>
            ))}
          </div>
        </div>
      )}
    </div>
  )
}

export default Campanita
