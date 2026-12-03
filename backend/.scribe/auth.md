# Cómo autenticarse

Para autenticarte, envía la cabecera **`Authorization`** con el valor **`"Bearer {TOKEN}"`**.

Las rutas que necesitan token tienen la etiqueta `requires authentication`.

El token se obtiene con <code>POST /api/login</code> y se envía en la cabecera <code>Authorization: Bearer {TOKEN}</code>.
