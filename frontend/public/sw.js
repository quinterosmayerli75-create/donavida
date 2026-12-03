// Módulo 1 (Mayerli): service worker de DonaVida.
// Corre en segundo plano aunque la página esté cerrada: recibe los avisos push
// del backend y los muestra arriba de la pantalla (como WhatsApp), con sonido.

self.addEventListener('install', () => self.skipWaiting())
self.addEventListener('activate', (evento) => evento.waitUntil(self.clients.claim()))

// Llega un aviso del servidor
self.addEventListener('push', (evento) => {
  let aviso = { titulo: 'DonaVida', mensaje: 'Tienes un aviso nuevo', url: '/', tipo: 'sistema', id: Date.now() }
  try {
    aviso = { ...aviso, ...evento.data.json() }
  } catch {
    // Si llega sin datos se muestra el aviso genérico
  }

  const urgente = aviso.tipo === 'solicitud_urgente'

  evento.waitUntil(
    (async () => {
      await self.registration.showNotification(urgente ? `🩸 ${aviso.titulo}` : aviso.titulo, {
        body: aviso.mensaje,
        icon: '/icono-192.png',
        // Silueta pequeña que Android pone en la barra de arriba
        badge: '/icono-aviso-96.png',
        tag: `donavida-${aviso.id}`,
        // silent: false → suena el tono de notificación del celular o la computadora
        silent: false,
        vibrate: urgente ? [300, 120, 300, 120, 300] : [200, 100, 200],
        // Las urgencias se quedan en pantalla hasta que el donante las toque
        requireInteraction: urgente,
        data: { url: aviso.url },
        actions: urgente ? [{ action: 'ver', title: 'Ver solicitud' }] : [],
      })

      // Si DonaVida está abierta, se le avisa para que suene el "tin" y se actualice la campanita
      const ventanas = await self.clients.matchAll({ type: 'window', includeUncontrolled: true })
      ventanas.forEach((ventana) => ventana.postMessage({ tipo: 'aviso-nuevo', aviso }))
    })(),
  )
})

// El usuario toca el aviso: se abre DonaVida en la pantalla correspondiente
self.addEventListener('notificationclick', (evento) => {
  evento.notification.close()
  const destino = new URL(evento.notification.data?.url || '/', self.location.origin).href

  evento.waitUntil(
    (async () => {
      const ventanas = await self.clients.matchAll({ type: 'window', includeUncontrolled: true })
      const abierta = ventanas.find((ventana) => ventana.url.startsWith(self.location.origin))
      if (abierta) {
        await abierta.focus()
        return abierta.navigate(destino)
      }
      return self.clients.openWindow(destino)
    })(),
  )
})
