# Introducción

API de la red de donantes de sangre de Cochabamba: donantes, hospitales, solicitudes urgentes, citas, donaciones, campañas y avisos.

<aside>
    <strong>URL base</strong>: <code>http://localhost:8000</code>
</aside>

    Todas las rutas empiezan con `/api` y responden en JSON.

    **Roles:** administrador, hospital y donante. Cada grupo indica qué rol puede usar sus rutas.

    **Cuentas de prueba** (contraseña `password123`): `admin@donavida.test`, `central@donavida.test`, `sofia@donavida.test`.

    <aside>Las fechas se envían y se reciben en UTC (formato ISO 8601). La app las muestra en hora de Bolivia.</aside>

