import { useEffect, useMemo, type ReactNode } from 'react'
import { divIcon, latLng, type LatLngTuple } from 'leaflet'
import { Circle, MapContainer, Marker, TileLayer, useMap, type MarkerProps } from 'react-leaflet'

const colores = { marca: 'bg-marca', exito: 'bg-exito', info: 'bg-info' } as const
type Tono = keyof typeof colores

const iconoBarrido = divIcon({
  className: 'pointer-events-none',
  iconSize: [0, 0],
  html: `<div class="absolute -translate-x-1/2 -translate-y-1/2" aria-hidden="true">
    <div class="size-[120vmax] rounded-full motion-safe:animate-[spin_5s_linear_infinite]"
      style="background: conic-gradient(transparent 290deg, rgba(225,29,72,.10) 330deg, rgba(225,29,72,.30) 359deg, rgba(225,29,72,.55) 360deg)"></div>
  </div>`,
})

function iconoAnillo(km: number) {
  return divIcon({
    className: 'pointer-events-none',
    iconSize: [44, 18],
    html: `<span class="grid h-[18px] place-items-center rounded-full bg-white/90 text-[10px] font-semibold text-texto-suave shadow">${km} km</span>`,
  })
}

export function MarcadorRadar({ texto, tono, pulso = false, destacado = false, ...props }: Omit<MarkerProps, 'icon'> & {
  texto: string
  tono: Tono
  pulso?: boolean
  destacado?: boolean
}) {
  const icono = useMemo(() => {
    const exterior = document.createElement('div')
    exterior.className = 'relative grid size-11 place-items-center'
    if (pulso) {
      const pulsoVisual = document.createElement('span')
      pulsoVisual.className = `absolute size-11 rounded-full opacity-30 motion-safe:animate-ping ${colores[tono]}`
      pulsoVisual.setAttribute('aria-hidden', 'true')
      exterior.append(pulsoVisual)
    }

    const etiqueta = document.createElement('span')
    const tamano = destacado ? 'size-11 ring-4 ring-marca/30' : tono === 'info' ? 'size-8' : 'size-9'
    etiqueta.className = `relative grid ${tamano} place-items-center rounded-full border-[3px] border-white ${colores[tono]} text-[11px] font-bold text-white shadow-lg transition-all`
    etiqueta.textContent = texto
    exterior.append(etiqueta)
    return divIcon({ className: '', iconSize: [44, 44], html: exterior })
  }, [texto, tono, pulso, destacado])

  return <Marker {...props} icon={icono} />
}

function Encuadre({ centro, alcanceKm }: { centro: LatLngTuple; alcanceKm: number }) {
  const mapa = useMap()
  const [latitud, longitud] = centro

  useEffect(() => {
    const limites = latLng(latitud, longitud).toBounds(alcanceKm * 2 * 1000 * 1.08)
    const ajustar = () => {
      mapa.invalidateSize({ pan: false })
      mapa.fitBounds(limites, { animate: false, maxZoom: 15 })
    }
    ajustar()
    const observador = new ResizeObserver(ajustar)
    observador.observe(mapa.getContainer())
    return () => observador.disconnect()
  }, [mapa, latitud, longitud, alcanceKm])

  return null
}

export function MapaRadar({ centro, alcanceKm, anillos, leyenda, desplazable = false, altura = 'h-[340px]', children }: {
  centro: LatLngTuple
  alcanceKm: number
  anillos: number[]
  leyenda: { texto: string; tono: Tono }[]
  desplazable?: boolean
  altura?: string
  children: ReactNode
}) {
  const origen = latLng(centro)

  return (
    <div className={`relative isolate ${altura} overflow-hidden rounded-2xl border border-borde`}>
      <MapContainer
        center={centro}
        zoom={12}
        zoomSnap={0.25}
        zoomAnimation={false}
        dragging={desplazable}
        scrollWheelZoom={desplazable ? false : 'center'}
        doubleClickZoom={desplazable ? true : 'center'}
        touchZoom={desplazable ? true : 'center'}
        className="h-full w-full"
      >
        <Encuadre centro={centro} alcanceKm={alcanceKm} />
        <TileLayer
          attribution='&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
          url="https://tile.openstreetmap.org/{z}/{x}/{y}.png"
          className="[filter:grayscale(0.85)_brightness(1.06)_contrast(0.9)]"
          maxZoom={19}
        />
        {anillos.map((km, i) => (
          <Circle key={km} center={centro} radius={km * 1000} interactive={false} pathOptions={{
            color: '#e11d48', weight: 1.2, opacity: 0.45, dashArray: i === anillos.length - 1 ? '6 6' : undefined,
            fillColor: '#e11d48', fillOpacity: i === 0 ? 0.06 : 0.015,
          }} />
        ))}
        {/* El barrido se ancla a la ubicación de origen al mover el mapa. */}
        <Marker position={centro} pane="overlayPane" icon={iconoBarrido} interactive={false} keyboard={false} />
        {anillos.map((km) => (
          <Marker key={km} position={[origen.toBounds(km * 2000).getNorth(), origen.lng]} icon={iconoAnillo(km)} interactive={false} keyboard={false} />
        ))}
        {children}
      </MapContainer>
      <div className="pointer-events-none absolute bottom-2.5 left-2.5 z-[460] flex flex-wrap gap-x-3 gap-y-1 rounded-2xl bg-white/90 px-3 py-1.5 text-[11px] font-medium text-texto-suave shadow">
        {leyenda.map(({ texto, tono }) => (
          <span key={texto} className="flex items-center gap-1.5">
            <span className={`size-2.5 rounded-full ${colores[tono]}`} /> {texto}
          </span>
        ))}
      </div>
    </div>
  )
}
