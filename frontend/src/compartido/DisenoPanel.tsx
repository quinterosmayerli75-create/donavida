import { useState } from 'react'
import { Link, NavLink, Outlet, useLocation } from 'react-router-dom'
import { IconCirclePlus, IconDroplet, IconLogout, IconMenu2, IconX } from '@tabler/icons-react'
import { useQuery } from '@tanstack/react-query'
import { Boton } from './ui'
import BannerAvisos from '../modulos/autenticacion/BannerAvisos'
import Campanita from '../modulos/autenticacion/Campanita'
import { useSesion } from '../modulos/autenticacion/sesion'
import { obtenerHospitales } from '../modulos/administrador/api'
import { obtenerHistorial } from '../modulos/donantes/api'
import { obtenerSolicitudesDonante } from '../modulos/donantes/apiPortal'
import { obtenerSolicitudesHospital } from '../modulos/hospitales/api'
import { claveSolicitudesHospital, solicitudVigente } from '../modulos/hospitales/solicitudes'
import { menus } from './menus'

// Módulo 1 (Mayerli): diseño general de los paneles.
// Menú lateral según el rol + barra superior. Cada pantalla se dibuja en <Outlet />.
// En la computadora el menú está siempre a la izquierda; en el celular se esconde
// y se abre con el botón ☰ de la barra superior.
function DisenoPanel() {
  const { usuario, cerrarSesion } = useSesion()
  const { pathname } = useLocation()
  const [menuAbierto, setMenuAbierto] = useState(false)
  const cerrarMenu = () => setMenuAbierto(false)
  const solicitudesHospital = useQuery({
    queryKey: claveSolicitudesHospital(usuario?.id),
    queryFn: obtenerSolicitudesHospital,
    enabled: usuario?.rol.nombre === 'hospital',
  })
  // Numeritos rojos del menú con datos reales. Usan las mismas claves que las
  // pantallas, así comparten la misma consulta y no se pide dos veces a la API.
  const hospitalesRed = useQuery({
    queryKey: ['admin', 'hospitales'],
    queryFn: obtenerHospitales,
    enabled: usuario?.rol.nombre === 'administrador',
  })
  const solicitudesDonante = useQuery({
    queryKey: ['donante', 'solicitudes'],
    queryFn: obtenerSolicitudesDonante,
    enabled: usuario?.rol.nombre === 'donante',
    refetchInterval: 60_000,
  })
  // Para el contador de impacto del donante (misma consulta que la pantalla Historial)
  const historialDonante = useQuery({
    queryKey: ['donante', 'historial'],
    queryFn: obtenerHistorial,
    enabled: usuario?.rol.nombre === 'donante',
  })

  if (usuario === null) return null

  // Cada donación de sangre se separa en glóbulos rojos, plasma y plaquetas: puede ayudar hasta a 3 personas
  let textoPie = menus[usuario.rol.nombre].pie.texto
  const totalDonaciones = historialDonante.data?.total_donaciones
  if (usuario.rol.nombre === 'donante' && totalDonaciones !== undefined) {
    textoPie =
      totalDonaciones === 0
        ? 'Tu primera donación puede ayudar hasta a 3 personas.'
        : `Tus ${totalDonaciones} ${totalDonaciones === 1 ? 'donación puede' : 'donaciones pueden'} haber ayudado hasta a ${totalDonaciones * 3} personas.`
  }

  const solicitudesActivas = solicitudesHospital.data?.filter((solicitud) =>
    solicitudVigente(solicitud, solicitudesHospital.dataUpdatedAt),
  ).length
  // Si el número es 0 no se muestra nada (|| undefined)
  const insignias: Record<string, number | undefined> = {
    '/hospital/solicitudes': solicitudesActivas || undefined,
    '/admin/hospitales': hospitalesRed.data?.filter((hospital) => !hospital.verificado).length || undefined,
    '/donante/solicitudes': solicitudesDonante.data?.length || undefined,
  }
  const menu = menus[usuario.rol.nombre]
  const actual = menu.opciones.find((opcion) => opcion.ruta === pathname) ?? menu.opciones[0]
  const IconoRol = menu.icono
  const IconoPie = menu.pie.icono

  // Datos que se muestran junto al avatar según el rol
  let detalle = 'Administrador'
  if (usuario.donante) detalle = `Donante · ${usuario.donante.tipo_sangre.codigo.replace('-', '−')}`
  if (usuario.hospital) detalle = usuario.hospital.razon_social
  const iniciales = usuario.nombre
    .split(' ')
    .slice(0, 2)
    .map((parte) => parte[0])
    .join('')
    .toUpperCase()

  return (
    <div className="flex min-h-screen">
      {/* Fondo oscuro detrás del menú abierto en el celular: tocarlo cierra el menú */}
      {menuAbierto && <div className="fixed inset-0 z-[1000] bg-black/40 lg:hidden" onClick={cerrarMenu} aria-hidden="true" />}

      <aside
        className={`fixed inset-y-0 left-0 z-[1001] flex h-dvh w-[270px] max-w-[85vw] flex-none flex-col overflow-y-auto border-r border-borde bg-white px-3.5 py-5 transition-transform duration-200 lg:sticky lg:top-0 lg:z-auto lg:h-screen lg:w-[250px] lg:translate-x-0 ${
          menuAbierto ? 'translate-x-0 shadow-2xl' : '-translate-x-full'
        }`}
      >
        <div className="flex items-center gap-2.5 px-1.5 pb-5">
          <span className="grid h-10 w-10 place-items-center rounded-xl bg-marca text-white">
            <IconDroplet size={22} />
          </span>
          <div className="flex-1">
            <b className="block text-[17px]">DonaVida</b>
            <small className="text-xs text-texto-suave">Cochabamba</small>
          </div>
          <button onClick={cerrarMenu} className="grid h-9 w-9 place-items-center rounded-full hover:bg-fondo lg:hidden" aria-label="Cerrar menú">
            <IconX size={20} />
          </button>
        </div>

        <div className="mb-5 flex items-center gap-2.5 rounded-xl bg-fondo px-3 py-2.5">
          <span className="grid h-9 w-9 place-items-center rounded-full" style={{ background: `${menu.color}1A`, color: menu.color }}>
            <IconoRol size={18} />
          </span>
          <div>
            <small className="block text-[11px] text-texto-suave">Portal</small>
            <b className="text-[13px]">{menu.nombrePortal}</b>
          </div>
        </div>

        <p className="px-2.5 pb-2 text-[11px] uppercase tracking-wider text-gray-400">Menú</p>
        <nav className="space-y-1">
          {menu.opciones.map((opcion) => {
            const IconoOpcion = opcion.icono
            const insignia = insignias[opcion.ruta]
            return (
              <NavLink
                key={opcion.ruta}
                to={opcion.ruta}
                end
                onClick={cerrarMenu}
                className={({ isActive }) =>
                  `flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium transition ${
                    isActive ? 'bg-marca text-white' : 'text-[#3b4152] hover:bg-fondo'
                  }`
                }
              >
                {({ isActive }) => (
                  <>
                    <IconoOpcion size={20} />
                    {opcion.texto}
                    {insignia !== undefined && (
                      <span
                        className={`ml-auto rounded-full px-[7px] py-px text-[11px] ${
                          isActive ? 'bg-white text-marca-oscuro' : 'bg-marca-oscuro text-white'
                        }`}
                      >
                        {insignia}
                      </span>
                    )}
                  </>
                )}
              </NavLink>
            )
          })}
        </nav>

        {/* En el celular el botón principal (por ejemplo "Nueva solicitud") no entra arriba: va en el menú */}
        {menu.accion && (
          <Link to={menu.accion.ruta} onClick={cerrarMenu} className="mt-4 sm:hidden">
            <Boton variante="principal" className="w-full justify-center py-[11px]">
              <IconCirclePlus size={17} />
              {menu.accion.texto}
            </Boton>
          </Link>
        )}

        <div className="mt-auto rounded-2xl bg-marca-suave p-3.5">
          <b className="flex items-center gap-1.5 text-[13px] text-marca-oscuro">
            <IconoPie size={16} />
            {menu.pie.titulo}
          </b>
          <p className="mt-1.5 text-xs leading-relaxed text-texto-suave">{textoPie}</p>
        </div>
        <button onClick={cerrarSesion} className="flex items-center gap-2 px-2 pt-3 text-[13px] text-texto-suave hover:text-marca">
          <IconLogout size={17} />
          Cerrar sesión
        </button>
      </aside>

      <main className="min-w-0 flex-1">
        <header className="sticky top-0 z-[800] flex h-16 items-center gap-3 border-b border-borde bg-white/95 px-4 backdrop-blur sm:h-[72px] sm:gap-4 sm:px-7">
          <button
            onClick={() => setMenuAbierto(true)}
            className="-ml-1 grid h-10 w-10 flex-none place-items-center rounded-full hover:bg-fondo lg:hidden"
            aria-label="Abrir menú"
          >
            <IconMenu2 size={22} />
          </button>
          <div className="min-w-0 flex-1">
            <h1 className="truncate text-[17px] font-bold sm:text-[19px]">
              {usuario.donante && pathname === '/donante' ? `Hola, ${usuario.nombre.split(' ')[0]}` : actual.texto}
            </h1>
            <p className="truncate text-xs text-texto-suave">{actual.subtitulo}</p>
          </div>
          <Campanita />
          <div className="flex items-center gap-2.5">
            {usuario.donante?.foto_url ? (
              <img src={usuario.donante.foto_url} alt="" className="h-[38px] w-[38px] rounded-full object-cover" />
            ) : (
              <span className="grid h-[38px] w-[38px] place-items-center rounded-full bg-marca text-[13px] font-semibold text-white">
                {iniciales}
              </span>
            )}
            <div className="hidden md:block">
              <b className="block text-[13px]">{usuario.nombre}</b>
              <small className="text-[11px] text-texto-suave">{detalle}</small>
            </div>
          </div>
          {menu.accion && (
            <Link to={menu.accion.ruta} className="hidden sm:block">
              <Boton variante="principal" className="px-[18px] py-[11px]">
                <IconCirclePlus size={17} />
                {menu.accion.texto}
              </Boton>
            </Link>
          )}
        </header>
        <div className="px-4 pb-10 pt-5 sm:px-7 sm:pt-6">
          {usuario.rol.nombre === 'donante' && <BannerAvisos />}
          <Outlet />
        </div>
      </main>
    </div>
  )
}

export default DisenoPanel
