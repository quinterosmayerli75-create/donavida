export function enlaceWhatsApp(telefono: string | null | undefined, mensaje?: string) {
  if (!telefono) return null

  const compacto = telefono.replace(/[\s().-]/g, '')
  const prefijoInternacional = /^(\+|00)/
  const numero = compacto.replace(prefijoInternacional, '')
  if (!/^[1-9]\d{7,14}$/.test(numero)) return null

  const internacional = numero.length === 8 && !prefijoInternacional.test(compacto) ? `591${numero}` : numero
  if (internacional.startsWith('591') && !/^591[1-9]\d{7}$/.test(internacional)) return null

  const texto = mensaje ? `?text=${encodeURIComponent(mensaje)}` : ''
  return `https://wa.me/${internacional}${texto}`
}
