import { useState, type FormEvent } from 'react'
import { IconAdjustments, IconMapPin, IconUser } from '@tabler/icons-react'
import { MapaElegirPunto } from '../../compartido/MapaElegirPunto'
import { ZONAS } from '../../compartido/zonas'
import { Fila, Interruptor } from '../../compartido/maqueta'
import { Boton, Campo, Cargando, MensajeError, MensajeExito, Selector, Tarjeta } from '../../compartido/ui'
import { erroresDeValidacion, mensajeDeError } from '../../compartido/utilidades'
import { soloLetras, soloNumeros } from '../../compartido/validaciones'
import type { PerfilDonante } from './api'
import { useActualizarPerfil, usePerfilDonante } from './consultas'

// Donante › Mi perfil
// GET /donante/perfil para cargar y PUT /donante/perfil para guardar (solo se envía lo que cambia en cada tarjeta).
// El CI, el correo y el grupo sanguíneo no se pueden cambiar desde aquí.

function DatosPersonales({ perfil }: { perfil: PerfilDonante }) {
  const guardar = useActualizarPerfil()
  const [datos, setDatos] = useState({
    nombre: perfil.nombre,
    apellidos: perfil.apellidos,
    telefono: perfil.telefono,
    zona: perfil.zona ?? '',
    direccion: perfil.direccion ?? '',
  })
  const errores = erroresDeValidacion(guardar.error)
  const error = (campo: string) => errores[campo]?.[0]

  // Si la zona guardada no está en la lista (datos antiguos), se agrega para no perderla
  const zonas = datos.zona && !ZONAS.includes(datos.zona) ? [datos.zona, ...ZONAS] : ZONAS

  function enviar(evento: FormEvent) {
    evento.preventDefault()
    guardar.mutate({
      ...datos,
      zona: datos.zona === '' ? null : datos.zona,
      direccion: datos.direccion.trim() === '' ? null : datos.direccion.trim(),
    })
  }

  return (
    <Tarjeta titulo="Datos personales" icono={IconUser}>
      <form onSubmit={enviar}>
        <div className="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
          <Campo etiqueta="Nombre" obligatorio value={datos.nombre} error={error('nombre')} onChange={(e) => setDatos({ ...datos, nombre: soloLetras(e.target.value) })} />
          <Campo
            etiqueta="Apellidos"
            obligatorio
            value={datos.apellidos}
            error={error('apellidos')}
            onChange={(e) => setDatos({ ...datos, apellidos: soloLetras(e.target.value) })}
          />
          <Campo etiqueta="Carnet de identidad" value={perfil.ci} disabled ayuda="No se puede cambiar" />
          <Campo
            etiqueta="Teléfono"
            obligatorio
            inputMode="numeric"
            value={datos.telefono}
            error={error('telefono')}
            onChange={(e) => setDatos({ ...datos, telefono: soloNumeros(e.target.value) })}
          />
          <Campo etiqueta="Correo" value={perfil.email} disabled ayuda="No se puede cambiar" />
          {/* El grupo sanguíneo no se cambia aquí: si está mal, lo corrige el administrador */}
          <Campo etiqueta="Grupo sanguíneo" value={perfil.tipo_sangre.codigo.replace('-', '−')} disabled ayuda="No se puede cambiar" />
          <Selector etiqueta="Zona" value={datos.zona} error={error('zona')} onChange={(e) => setDatos({ ...datos, zona: e.target.value })}>
            <option value="">Sin zona</option>
            {zonas.map((zona) => (
              <option key={zona}>{zona}</option>
            ))}
          </Selector>
          <Campo etiqueta="Dirección" value={datos.direccion} error={error('direccion')} onChange={(e) => setDatos({ ...datos, direccion: e.target.value })} />
        </div>

        <div className="mt-[18px] flex items-center justify-end gap-3">
          {guardar.isSuccess && <MensajeExito>Datos guardados</MensajeExito>}
          {guardar.isError && Object.keys(errores).length === 0 && <MensajeError>{mensajeDeError(guardar.error)}</MensajeError>}
          <Boton type="submit" variante="principal" disabled={guardar.isPending}>
            {guardar.isPending ? 'Guardando...' : 'Guardar cambios'}
          </Boton>
        </div>
      </form>
    </Tarjeta>
  )
}

// Opciones de "Distancia máxima" (el backend acepta de 1 a 50 km)
const DISTANCIAS_KM = [3, 5, 10, 15, 20, 30, 50]

// Cada cambio se guarda al momento con PUT /donante/perfil (solo el campo que cambió)
function Disponibilidad({ perfil }: { perfil: PerfilDonante }) {
  const guardar = useActualizarPerfil()

  return (
    <Tarjeta titulo="Disponibilidad" icono={IconAdjustments}>
      <Fila>
        <div className="flex-1">
          <b className="block">Disponible para donar</b>
          <small className="text-xs text-texto-suave">Recibirás avisos de urgencias</small>
        </div>
        {/* Se guarda en cuanto se toca el interruptor */}
        <Interruptor encendido={perfil.disponible} alCambiar={(valor) => guardar.mutate({ disponible: valor })} />
      </Fila>
      <Fila>
        <div className="flex-1">
          <b className="block">Distancia máxima</b>
          <small className="text-xs text-texto-suave">Hospitales a menos de {perfil.distancia_maxima_km} km</small>
        </div>
        <select
          value={perfil.distancia_maxima_km}
          onChange={(e) => guardar.mutate({ distancia_maxima_km: Number(e.target.value) })}
          disabled={guardar.isPending}
          className="rounded-full bg-fondo px-2.5 py-1 text-[11px] font-semibold text-texto-suave outline-none"
          aria-label="Distancia máxima"
        >
          {DISTANCIAS_KM.map((km) => (
            <option key={km} value={km}>
              {km} km
            </option>
          ))}
        </select>
      </Fila>
      <Fila>
        <div className="flex-1">
          <b className="block">Avisos por correo</b>
          <small className="text-xs text-texto-suave">Además de la app</small>
        </div>
        <Interruptor encendido={perfil.avisos_correo} alCambiar={(valor) => guardar.mutate({ avisos_correo: valor })} />
      </Fila>
      {guardar.isError && <MensajeError>{mensajeDeError(guardar.error)}</MensajeError>}
    </Tarjeta>
  )
}

// Ubicación del donante: con ella los hospitales encuentran a los donantes más cercanos
function Ubicacion({ perfil }: { perfil: PerfilDonante }) {
  const guardar = useActualizarPerfil()
  const guardado: [number, number] | null = perfil.latitud !== null && perfil.longitud !== null ? [perfil.latitud, perfil.longitud] : null
  const [punto, setPunto] = useState<[number, number] | null>(guardado)
  const cambiado = punto !== null && (guardado === null || punto[0] !== guardado[0] || punto[1] !== guardado[1])

  return (
    <Tarjeta titulo="Mi ubicación" subtitulo="Toca el mapa donde vives" icono={IconMapPin}>
      <MapaElegirPunto punto={punto} alElegir={setPunto} alto="h-56" />
      <div className="mt-3 flex items-center justify-between gap-3">
        <small className="text-xs text-texto-suave">
          {guardado ? 'Los hospitales cercanos podrán encontrarte.' : 'Aún no marcaste tu ubicación.'}
        </small>
        <Boton
          variante="borde"
          pequeno
          disabled={!cambiado || guardar.isPending}
          onClick={() => punto && guardar.mutate({ latitud: Number(punto[0].toFixed(7)), longitud: Number(punto[1].toFixed(7)) })}
        >
          {guardar.isPending ? 'Guardando...' : 'Guardar ubicación'}
        </Boton>
      </div>
      {guardar.isSuccess && !cambiado && (
        <div className="mt-3">
          <MensajeExito>Ubicación guardada</MensajeExito>
        </div>
      )}
      {guardar.isError && (
        <div className="mt-3">
          <MensajeError>{mensajeDeError(guardar.error)}</MensajeError>
        </div>
      )}
    </Tarjeta>
  )
}

function PaginaPerfil() {
  const perfil = usePerfilDonante()

  if (perfil.isLoading) return <Cargando />
  if (perfil.isError || !perfil.data) return <MensajeError>{mensajeDeError(perfil.error)}</MensajeError>

  return (
    <div className="grid grid-cols-1 gap-[18px] lg:grid-cols-[1.4fr_1fr]">
      <DatosPersonales perfil={perfil.data} />
      <div className="grid content-start gap-[18px]">
        <Disponibilidad perfil={perfil.data} />
        <Ubicacion perfil={perfil.data} />
      </div>
    </div>
  )
}

export default PaginaPerfil
