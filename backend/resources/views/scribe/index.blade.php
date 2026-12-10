<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>DonaVida · Documentación de la API</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://localhost:8000";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.11.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.11.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Buscar">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduccion" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduccion">
                    <a href="#introduccion">Introducción</a>
                </li>
                            </ul>
                    <ul id="tocify-header-como-autenticarse" class="tocify-header">
                <li class="tocify-item level-1" data-unique="como-autenticarse">
                    <a href="#como-autenticarse">Cómo autenticarse</a>
                </li>
                            </ul>
                    <ul id="tocify-header-administrador" class="tocify-header">
                <li class="tocify-item level-1" data-unique="administrador">
                    <a href="#administrador">Administrador</a>
                </li>
                                    <ul id="tocify-subheader-administrador" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="administrador-GETapi-admin-hospitales">
                                <a href="#administrador-GETapi-admin-hospitales">GET /api/admin/hospitales
GET /api/admin/hospitales?verificado=0   (solo los pendientes)
GET /api/admin/hospitales?verificado=1   (solo los validados)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administrador-PATCHapi-admin-hospitales--hospital_id--validar">
                                <a href="#administrador-PATCHapi-admin-hospitales--hospital_id--validar">PATCH /api/admin/hospitales/{hospital}/validar
Aprueba el hospital: ya puede iniciar sesión y publicar solicitudes.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administrador-PATCHapi-admin-hospitales--hospital_id--desactivar">
                                <a href="#administrador-PATCHapi-admin-hospitales--hospital_id--desactivar">PATCH /api/admin/hospitales/{hospital}/desactivar
Desactiva la cuenta del hospital (eliminación lógica: no se borra nada).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administrador-GETapi-admin-usuarios">
                                <a href="#administrador-GETapi-admin-usuarios">GET /api/admin/usuarios
GET /api/admin/usuarios?rol=donante   (donante | hospital | administrador)
Devuelve la lista de cuentas y cuántas hay de cada rol.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administrador-PATCHapi-admin-usuarios--usuario_id--estado">
                                <a href="#administrador-PATCHapi-admin-usuarios--usuario_id--estado">PATCH /api/admin/usuarios/{usuario}/estado   { "estado": "activo" | "inactivo" }
Suspende o reactiva la cuenta de un donante o de otro administrador.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administrador-GETapi-admin-campanas">
                                <a href="#administrador-GETapi-admin-campanas">GET /api/admin/campanas
Todas las campañas de la red (de todos los hospitales), las más próximas primero.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administrador-GETapi-admin-mapa">
                                <a href="#administrador-GETapi-admin-mapa">GET /api/admin/mapa</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administrador-POSTapi-admin-hospitales">
                                <a href="#administrador-POSTapi-admin-hospitales">POST /api/admin/hospitales
El administrador registra un hospital: queda validado y activo de una vez.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administrador-PUTapi-admin-hospitales--hospital_id-">
                                <a href="#administrador-PUTapi-admin-hospitales--hospital_id-">PUT /api/admin/hospitales/{hospital}
Edita los datos del hospital y de su responsable. La contraseña es opcional.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administrador-POSTapi-admin-donantes">
                                <a href="#administrador-POSTapi-admin-donantes">POST /api/admin/donantes
El administrador registra un donante (por ejemplo, en una campaña presencial).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administrador-GETapi-admin-donantes--donante_id-">
                                <a href="#administrador-GETapi-admin-donantes--donante_id-">GET /api/admin/donantes/{donante}
Datos completos de un donante (para el formulario de edición).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administrador-PUTapi-admin-donantes--donante_id-">
                                <a href="#administrador-PUTapi-admin-donantes--donante_id-">PUT /api/admin/donantes/{donante}
Edita los datos de un donante. La contraseña es opcional (solo si se quiere cambiar).</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-autenticacion" class="tocify-header">
                <li class="tocify-item level-1" data-unique="autenticacion">
                    <a href="#autenticacion">Autenticación</a>
                </li>
                                    <ul id="tocify-subheader-autenticacion" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="autenticacion-POSTapi-registro-donante">
                                <a href="#autenticacion-POSTapi-registro-donante">POST /api/registro/donante
Crea el usuario (rol donante) y su perfil de donante en una sola operación.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="autenticacion-POSTapi-registro-hospital">
                                <a href="#autenticacion-POSTapi-registro-hospital">POST /api/registro/hospital
Crea el usuario (rol hospital) en estado "pendiente".</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="autenticacion-POSTapi-login">
                                <a href="#autenticacion-POSTapi-login">POST /api/login</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="autenticacion-POSTapi-contrasena-olvide">
                                <a href="#autenticacion-POSTapi-contrasena-olvide">POST /api/contrasena/olvide</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="autenticacion-POSTapi-contrasena-restablecer">
                                <a href="#autenticacion-POSTapi-contrasena-restablecer">POST /api/contrasena/restablecer</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="autenticacion-GETapi-yo">
                                <a href="#autenticacion-GETapi-yo">GET /api/yo   (requiere token)
Devuelve los datos del usuario que inició sesión.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="autenticacion-POSTapi-logout">
                                <a href="#autenticacion-POSTapi-logout">POST /api/logout   (requiere token)
Borra solo el token con el que se hizo la petición.</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-citas-donaciones-y-campanas" class="tocify-header">
                <li class="tocify-item level-1" data-unique="citas-donaciones-y-campanas">
                    <a href="#citas-donaciones-y-campanas">Citas, donaciones y campañas</a>
                </li>
                                    <ul id="tocify-subheader-citas-donaciones-y-campanas" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="citas-donaciones-y-campanas-GETapi-donante-citas">
                                <a href="#citas-donaciones-y-campanas-GETapi-donante-citas">GET api/donante/citas</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="citas-donaciones-y-campanas-POSTapi-donante-citas">
                                <a href="#citas-donaciones-y-campanas-POSTapi-donante-citas">POST api/donante/citas</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="citas-donaciones-y-campanas-PATCHapi-donante-citas--cita--cancelar">
                                <a href="#citas-donaciones-y-campanas-PATCHapi-donante-citas--cita--cancelar">PATCH api/donante/citas/{cita}/cancelar</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="citas-donaciones-y-campanas-GETapi-hospital-citas">
                                <a href="#citas-donaciones-y-campanas-GETapi-hospital-citas">GET api/hospital/citas</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="citas-donaciones-y-campanas-PATCHapi-hospital-citas--cita--asistencia">
                                <a href="#citas-donaciones-y-campanas-PATCHapi-hospital-citas--cita--asistencia">PATCH api/hospital/citas/{cita}/asistencia</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="citas-donaciones-y-campanas-PATCHapi-hospital-citas--cita--cancelar">
                                <a href="#citas-donaciones-y-campanas-PATCHapi-hospital-citas--cita--cancelar">PATCH api/hospital/citas/{cita}/cancelar</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="citas-donaciones-y-campanas-POSTapi-hospital-citas--cita--donacion">
                                <a href="#citas-donaciones-y-campanas-POSTapi-hospital-citas--cita--donacion">POST api/hospital/citas/{cita}/donacion</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="citas-donaciones-y-campanas-GETapi-hospital-donaciones">
                                <a href="#citas-donaciones-y-campanas-GETapi-hospital-donaciones">GET api/hospital/donaciones</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="citas-donaciones-y-campanas-GETapi-hospital-campanas">
                                <a href="#citas-donaciones-y-campanas-GETapi-hospital-campanas">GET api/hospital/campanas</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="citas-donaciones-y-campanas-POSTapi-hospital-campanas">
                                <a href="#citas-donaciones-y-campanas-POSTapi-hospital-campanas">POST api/hospital/campanas</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="citas-donaciones-y-campanas-GETapi-hospital-campanas--id-">
                                <a href="#citas-donaciones-y-campanas-GETapi-hospital-campanas--id-">GET api/hospital/campanas/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="citas-donaciones-y-campanas-PUTapi-hospital-campanas--id-">
                                <a href="#citas-donaciones-y-campanas-PUTapi-hospital-campanas--id-">PUT api/hospital/campanas/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="citas-donaciones-y-campanas-DELETEapi-hospital-campanas--id-">
                                <a href="#citas-donaciones-y-campanas-DELETEapi-hospital-campanas--id-">DELETE api/hospital/campanas/{id}</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-donantes" class="tocify-header">
                <li class="tocify-item level-1" data-unique="donantes">
                    <a href="#donantes">Donantes</a>
                </li>
                                    <ul id="tocify-subheader-donantes" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="donantes-GETapi-donante-perfil">
                                <a href="#donantes-GETapi-donante-perfil">GET /api/donante/perfil
Datos del donante con su tipo de sangre, su edad y si puede donar hoy.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="donantes-PUTapi-donante-perfil">
                                <a href="#donantes-PUTapi-donante-perfil">PUT /api/donante/perfil
Edita los datos del donante. Solo cambia los campos que se envían.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="donantes-GETapi-donante-puedo-donar">
                                <a href="#donantes-GETapi-donante-puedo-donar">GET /api/donante/puedo-donar
Aplica la regla de los 3 meses con Donante::puedeDonarHoy().</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="donantes-GETapi-donante-historial">
                                <a href="#donantes-GETapi-donante-historial">GET /api/donante/historial
Donaciones del donante (la más reciente primero) y su insignia "Héroe nivel X".</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="donantes-GETapi-donante-puntos-cercanos">
                                <a href="#donantes-GETapi-donante-puntos-cercanos">GET /api/donante/puntos-cercanos
"Puntos de donación cerca": campañas próximas con cupos libres, ordenadas por distancia.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="donantes-GETapi-donante-donaciones--donacion--certificado">
                                <a href="#donantes-GETapi-donante-donaciones--donacion--certificado">GET /api/donante/donaciones/{donacion}/certificado
Certificado en PDF de una donación válida del propio donante.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="donantes-GETapi-donante-solicitudes">
                                <a href="#donantes-GETapi-donante-solicitudes">GET api/donante/solicitudes</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="donantes-GETapi-donante-campanas">
                                <a href="#donantes-GETapi-donante-campanas">GET api/donante/campanas</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-general" class="tocify-header">
                <li class="tocify-item level-1" data-unique="general">
                    <a href="#general">General</a>
                </li>
                                    <ul id="tocify-subheader-general" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="general-GETapi-estado">
                                <a href="#general-GETapi-estado">GET api/estado</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="general-GETapi-tipos-sangre">
                                <a href="#general-GETapi-tipos-sangre">GET api/tipos-sangre</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-hospitales-y-solicitudes" class="tocify-header">
                <li class="tocify-item level-1" data-unique="hospitales-y-solicitudes">
                    <a href="#hospitales-y-solicitudes">Hospitales y solicitudes</a>
                </li>
                                    <ul id="tocify-subheader-hospitales-y-solicitudes" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="hospitales-y-solicitudes-GETapi-hospital-perfil">
                                <a href="#hospitales-y-solicitudes-GETapi-hospital-perfil">GET api/hospital/perfil</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="hospitales-y-solicitudes-PUTapi-hospital-perfil">
                                <a href="#hospitales-y-solicitudes-PUTapi-hospital-perfil">PUT api/hospital/perfil</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="hospitales-y-solicitudes-GETapi-hospital-solicitudes--solicitud--donantes-compatibles">
                                <a href="#hospitales-y-solicitudes-GETapi-hospital-solicitudes--solicitud--donantes-compatibles">GET api/hospital/solicitudes/{solicitud}/donantes-compatibles</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="hospitales-y-solicitudes-GETapi-hospital-solicitudes">
                                <a href="#hospitales-y-solicitudes-GETapi-hospital-solicitudes">GET api/hospital/solicitudes</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="hospitales-y-solicitudes-POSTapi-hospital-solicitudes">
                                <a href="#hospitales-y-solicitudes-POSTapi-hospital-solicitudes">POST api/hospital/solicitudes</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="hospitales-y-solicitudes-GETapi-hospital-solicitudes--solicitud-">
                                <a href="#hospitales-y-solicitudes-GETapi-hospital-solicitudes--solicitud-">GET api/hospital/solicitudes/{solicitud}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="hospitales-y-solicitudes-PUTapi-hospital-solicitudes--solicitud-">
                                <a href="#hospitales-y-solicitudes-PUTapi-hospital-solicitudes--solicitud-">PUT api/hospital/solicitudes/{solicitud}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="hospitales-y-solicitudes-DELETEapi-hospital-solicitudes--solicitud-">
                                <a href="#hospitales-y-solicitudes-DELETEapi-hospital-solicitudes--solicitud-">DELETE api/hospital/solicitudes/{solicitud}</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-indicadores" class="tocify-header">
                <li class="tocify-item level-1" data-unique="indicadores">
                    <a href="#indicadores">Indicadores</a>
                </li>
                                    <ul id="tocify-subheader-indicadores" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="indicadores-GETapi-hospital-indicadores">
                                <a href="#indicadores-GETapi-hospital-indicadores">GET api/hospital/indicadores</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="indicadores-GETapi-admin-indicadores">
                                <a href="#indicadores-GETapi-admin-indicadores">GET api/admin/indicadores</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-notificaciones" class="tocify-header">
                <li class="tocify-item level-1" data-unique="notificaciones">
                    <a href="#notificaciones">Notificaciones</a>
                </li>
                                    <ul id="tocify-subheader-notificaciones" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="notificaciones-GETapi-notificaciones">
                                <a href="#notificaciones-GETapi-notificaciones">GET /api/notificaciones
GET /api/notificaciones?leida=0   (solo las no leídas)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="notificaciones-GETapi-notificaciones-no-leidas">
                                <a href="#notificaciones-GETapi-notificaciones-no-leidas">GET /api/notificaciones/no-leidas
Devuelve solo el número, para el globito rojo de la campanita.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="notificaciones-PATCHapi-notificaciones-leer-todas">
                                <a href="#notificaciones-PATCHapi-notificaciones-leer-todas">PATCH /api/notificaciones/leer-todas</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="notificaciones-PATCHapi-notificaciones--notificacion_id--leer">
                                <a href="#notificaciones-PATCHapi-notificaciones--notificacion_id--leer">PATCH /api/notificaciones/{notificacion}/leer</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="notificaciones-GETapi-notificaciones-push-clave">
                                <a href="#notificaciones-GETapi-notificaciones-push-clave">GET /api/notificaciones/push/clave
Clave pública (VAPID) que el navegador necesita para suscribirse.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="notificaciones-POSTapi-notificaciones-push-suscripcion">
                                <a href="#notificaciones-POSTapi-notificaciones-push-suscripcion">POST /api/notificaciones/push/suscripcion
Guarda (o actualiza) la suscripción de este dispositivo para el usuario conectado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="notificaciones-DELETEapi-notificaciones-push-suscripcion">
                                <a href="#notificaciones-DELETEapi-notificaciones-push-suscripcion">DELETE /api/notificaciones/push/suscripcion
Deja de enviar avisos a este dispositivo (por ejemplo al cerrar sesión).</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">Ver colección de Postman</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">Ver especificación OpenAPI</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Actualizado: 03/12/2026</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduccion">Introducción</h1>
<p>API de la red de donantes de sangre de Cochabamba: donantes, hospitales, solicitudes urgentes, citas, donaciones, campañas y avisos.</p>
<aside>
    <strong>URL base</strong>: <code>http://localhost:8000</code>
</aside>
<pre><code>Todas las rutas empiezan con `/api` y responden en JSON.

**Roles:** administrador, hospital y donante. Cada grupo indica qué rol puede usar sus rutas.

**Cuentas de prueba** (contraseña `password123`): `admin@donavida.test`, `central@donavida.test`, `sofia@donavida.test`.

&lt;aside&gt;Las fechas se envían y se reciben en UTC (formato ISO 8601). La app las muestra en hora de Bolivia.&lt;/aside&gt;</code></pre>

        <h1 id="como-autenticarse">Cómo autenticarse</h1>
<p>Para autenticarte, envía la cabecera <strong><code>Authorization</code></strong> con el valor <strong><code>"Bearer {TOKEN}"</code></strong>.</p>
<p>Las rutas que necesitan token tienen la etiqueta <code>requires authentication</code>.</p>
<p>El token se obtiene con <code>POST /api/login</code> y se envía en la cabecera <code>Authorization: Bearer {TOKEN}</code>.</p>

        <h1 id="administrador">Administrador</h1>

    

                                <h2 id="administrador-GETapi-admin-hospitales">GET /api/admin/hospitales
GET /api/admin/hospitales?verificado=0   (solo los pendientes)
GET /api/admin/hospitales?verificado=1   (solo los validados)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-admin-hospitales">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/admin/hospitales" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/hospitales"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-admin-hospitales">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-admin-hospitales" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-admin-hospitales"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-admin-hospitales"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-admin-hospitales" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-admin-hospitales">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-admin-hospitales" data-method="GET"
      data-path="api/admin/hospitales"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-admin-hospitales', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-admin-hospitales"
                    onclick="tryItOut('GETapi-admin-hospitales');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-admin-hospitales"
                    onclick="cancelTryOut('GETapi-admin-hospitales');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-admin-hospitales"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/admin/hospitales</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-admin-hospitales"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-admin-hospitales"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-admin-hospitales"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="administrador-PATCHapi-admin-hospitales--hospital_id--validar">PATCH /api/admin/hospitales/{hospital}/validar
Aprueba el hospital: ya puede iniciar sesión y publicar solicitudes.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PATCHapi-admin-hospitales--hospital_id--validar">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://localhost:8000/api/admin/hospitales/1/validar" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/hospitales/1/validar"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PATCH",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-admin-hospitales--hospital_id--validar">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-admin-hospitales--hospital_id--validar" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-PATCHapi-admin-hospitales--hospital_id--validar"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-admin-hospitales--hospital_id--validar"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-admin-hospitales--hospital_id--validar" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-admin-hospitales--hospital_id--validar">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-PATCHapi-admin-hospitales--hospital_id--validar" data-method="PATCH"
      data-path="api/admin/hospitales/{hospital_id}/validar"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-admin-hospitales--hospital_id--validar', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-admin-hospitales--hospital_id--validar"
                    onclick="tryItOut('PATCHapi-admin-hospitales--hospital_id--validar');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-admin-hospitales--hospital_id--validar"
                    onclick="cancelTryOut('PATCHapi-admin-hospitales--hospital_id--validar');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-admin-hospitales--hospital_id--validar"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/admin/hospitales/{hospital_id}/validar</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-admin-hospitales--hospital_id--validar"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-admin-hospitales--hospital_id--validar"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-admin-hospitales--hospital_id--validar"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>hospital_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="hospital_id"                data-endpoint="PATCHapi-admin-hospitales--hospital_id--validar"
               value="1"
               data-component="url">
    <br>
<p>The ID of the hospital. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="administrador-PATCHapi-admin-hospitales--hospital_id--desactivar">PATCH /api/admin/hospitales/{hospital}/desactivar
Desactiva la cuenta del hospital (eliminación lógica: no se borra nada).</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PATCHapi-admin-hospitales--hospital_id--desactivar">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://localhost:8000/api/admin/hospitales/1/desactivar" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/hospitales/1/desactivar"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PATCH",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-admin-hospitales--hospital_id--desactivar">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-admin-hospitales--hospital_id--desactivar" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-PATCHapi-admin-hospitales--hospital_id--desactivar"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-admin-hospitales--hospital_id--desactivar"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-admin-hospitales--hospital_id--desactivar" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-admin-hospitales--hospital_id--desactivar">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-PATCHapi-admin-hospitales--hospital_id--desactivar" data-method="PATCH"
      data-path="api/admin/hospitales/{hospital_id}/desactivar"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-admin-hospitales--hospital_id--desactivar', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-admin-hospitales--hospital_id--desactivar"
                    onclick="tryItOut('PATCHapi-admin-hospitales--hospital_id--desactivar');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-admin-hospitales--hospital_id--desactivar"
                    onclick="cancelTryOut('PATCHapi-admin-hospitales--hospital_id--desactivar');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-admin-hospitales--hospital_id--desactivar"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/admin/hospitales/{hospital_id}/desactivar</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-admin-hospitales--hospital_id--desactivar"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-admin-hospitales--hospital_id--desactivar"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-admin-hospitales--hospital_id--desactivar"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>hospital_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="hospital_id"                data-endpoint="PATCHapi-admin-hospitales--hospital_id--desactivar"
               value="1"
               data-component="url">
    <br>
<p>The ID of the hospital. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="administrador-GETapi-admin-usuarios">GET /api/admin/usuarios
GET /api/admin/usuarios?rol=donante   (donante | hospital | administrador)
Devuelve la lista de cuentas y cuántas hay de cada rol.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-admin-usuarios">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/admin/usuarios" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/usuarios"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-admin-usuarios">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-admin-usuarios" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-admin-usuarios"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-admin-usuarios"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-admin-usuarios" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-admin-usuarios">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-admin-usuarios" data-method="GET"
      data-path="api/admin/usuarios"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-admin-usuarios', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-admin-usuarios"
                    onclick="tryItOut('GETapi-admin-usuarios');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-admin-usuarios"
                    onclick="cancelTryOut('GETapi-admin-usuarios');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-admin-usuarios"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/admin/usuarios</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-admin-usuarios"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-admin-usuarios"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-admin-usuarios"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>rol</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="rol"                data-endpoint="GETapi-admin-usuarios"
               value=""
               data-component="body">
    <br>

        </div>
        </form>

                    <h2 id="administrador-PATCHapi-admin-usuarios--usuario_id--estado">PATCH /api/admin/usuarios/{usuario}/estado   { &quot;estado&quot;: &quot;activo&quot; | &quot;inactivo&quot; }
Suspende o reactiva la cuenta de un donante o de otro administrador.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Los hospitales se validan o desactivan desde /api/admin/hospitales.</p>

<span id="example-requests-PATCHapi-admin-usuarios--usuario_id--estado">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://localhost:8000/api/admin/usuarios/1/estado" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"estado\": \"architecto\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/usuarios/1/estado"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "estado": "architecto"
};

fetch(url, {
    method: "PATCH",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-admin-usuarios--usuario_id--estado">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-admin-usuarios--usuario_id--estado" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-PATCHapi-admin-usuarios--usuario_id--estado"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-admin-usuarios--usuario_id--estado"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-admin-usuarios--usuario_id--estado" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-admin-usuarios--usuario_id--estado">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-PATCHapi-admin-usuarios--usuario_id--estado" data-method="PATCH"
      data-path="api/admin/usuarios/{usuario_id}/estado"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-admin-usuarios--usuario_id--estado', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-admin-usuarios--usuario_id--estado"
                    onclick="tryItOut('PATCHapi-admin-usuarios--usuario_id--estado');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-admin-usuarios--usuario_id--estado"
                    onclick="cancelTryOut('PATCHapi-admin-usuarios--usuario_id--estado');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-admin-usuarios--usuario_id--estado"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/admin/usuarios/{usuario_id}/estado</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-admin-usuarios--usuario_id--estado"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-admin-usuarios--usuario_id--estado"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-admin-usuarios--usuario_id--estado"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>usuario_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="usuario_id"                data-endpoint="PATCHapi-admin-usuarios--usuario_id--estado"
               value="1"
               data-component="url">
    <br>
<p>The ID of the usuario. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>estado</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="estado"                data-endpoint="PATCHapi-admin-usuarios--usuario_id--estado"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
        </form>

                    <h2 id="administrador-GETapi-admin-campanas">GET /api/admin/campanas
Todas las campañas de la red (de todos los hospitales), las más próximas primero.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-admin-campanas">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/admin/campanas" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/campanas"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-admin-campanas">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-admin-campanas" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-admin-campanas"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-admin-campanas"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-admin-campanas" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-admin-campanas">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-admin-campanas" data-method="GET"
      data-path="api/admin/campanas"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-admin-campanas', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-admin-campanas"
                    onclick="tryItOut('GETapi-admin-campanas');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-admin-campanas"
                    onclick="cancelTryOut('GETapi-admin-campanas');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-admin-campanas"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/admin/campanas</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-admin-campanas"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-admin-campanas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-admin-campanas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="administrador-GETapi-admin-mapa">GET /api/admin/mapa</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-admin-mapa">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/admin/mapa" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/mapa"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-admin-mapa">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-admin-mapa" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-admin-mapa"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-admin-mapa"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-admin-mapa" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-admin-mapa">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-admin-mapa" data-method="GET"
      data-path="api/admin/mapa"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-admin-mapa', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-admin-mapa"
                    onclick="tryItOut('GETapi-admin-mapa');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-admin-mapa"
                    onclick="cancelTryOut('GETapi-admin-mapa');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-admin-mapa"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/admin/mapa</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-admin-mapa"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-admin-mapa"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-admin-mapa"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="administrador-POSTapi-admin-hospitales">POST /api/admin/hospitales
El administrador registra un hospital: queda validado y activo de una vez.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-admin-hospitales">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/admin/hospitales" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/hospitales"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-admin-hospitales">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-admin-hospitales" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-POSTapi-admin-hospitales"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-admin-hospitales"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-admin-hospitales" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-admin-hospitales">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-POSTapi-admin-hospitales" data-method="POST"
      data-path="api/admin/hospitales"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-admin-hospitales', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-admin-hospitales"
                    onclick="tryItOut('POSTapi-admin-hospitales');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-admin-hospitales"
                    onclick="cancelTryOut('POSTapi-admin-hospitales');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-admin-hospitales"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/admin/hospitales</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-admin-hospitales"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-admin-hospitales"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-admin-hospitales"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-admin-hospitales"
               value=""
               data-component="body">
    <br>

        </div>
        </form>

                    <h2 id="administrador-PUTapi-admin-hospitales--hospital_id-">PUT /api/admin/hospitales/{hospital}
Edita los datos del hospital y de su responsable. La contraseña es opcional.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-admin-hospitales--hospital_id-">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/admin/hospitales/1" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/hospitales/1"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-admin-hospitales--hospital_id-">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-admin-hospitales--hospital_id-" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-PUTapi-admin-hospitales--hospital_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-admin-hospitales--hospital_id-"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-admin-hospitales--hospital_id-" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-admin-hospitales--hospital_id-">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-PUTapi-admin-hospitales--hospital_id-" data-method="PUT"
      data-path="api/admin/hospitales/{hospital_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-admin-hospitales--hospital_id-', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-admin-hospitales--hospital_id-"
                    onclick="tryItOut('PUTapi-admin-hospitales--hospital_id-');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-admin-hospitales--hospital_id-"
                    onclick="cancelTryOut('PUTapi-admin-hospitales--hospital_id-');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-admin-hospitales--hospital_id-"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/admin/hospitales/{hospital_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-admin-hospitales--hospital_id-"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-admin-hospitales--hospital_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-admin-hospitales--hospital_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>hospital_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="hospital_id"                data-endpoint="PUTapi-admin-hospitales--hospital_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the hospital. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="PUTapi-admin-hospitales--hospital_id-"
               value=""
               data-component="body">
    <br>

        </div>
        </form>

                    <h2 id="administrador-POSTapi-admin-donantes">POST /api/admin/donantes
El administrador registra un donante (por ejemplo, en una campaña presencial).</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-admin-donantes">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/admin/donantes" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/donantes"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-admin-donantes">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-admin-donantes" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-POSTapi-admin-donantes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-admin-donantes"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-admin-donantes" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-admin-donantes">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-POSTapi-admin-donantes" data-method="POST"
      data-path="api/admin/donantes"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-admin-donantes', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-admin-donantes"
                    onclick="tryItOut('POSTapi-admin-donantes');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-admin-donantes"
                    onclick="cancelTryOut('POSTapi-admin-donantes');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-admin-donantes"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/admin/donantes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-admin-donantes"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-admin-donantes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-admin-donantes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-admin-donantes"
               value=""
               data-component="body">
    <br>

        </div>
        </form>

                    <h2 id="administrador-GETapi-admin-donantes--donante_id-">GET /api/admin/donantes/{donante}
Datos completos de un donante (para el formulario de edición).</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-admin-donantes--donante_id-">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/admin/donantes/1" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/donantes/1"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-admin-donantes--donante_id-">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-admin-donantes--donante_id-" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-admin-donantes--donante_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-admin-donantes--donante_id-"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-admin-donantes--donante_id-" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-admin-donantes--donante_id-">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-admin-donantes--donante_id-" data-method="GET"
      data-path="api/admin/donantes/{donante_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-admin-donantes--donante_id-', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-admin-donantes--donante_id-"
                    onclick="tryItOut('GETapi-admin-donantes--donante_id-');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-admin-donantes--donante_id-"
                    onclick="cancelTryOut('GETapi-admin-donantes--donante_id-');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-admin-donantes--donante_id-"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/admin/donantes/{donante_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-admin-donantes--donante_id-"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-admin-donantes--donante_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-admin-donantes--donante_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>donante_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="donante_id"                data-endpoint="GETapi-admin-donantes--donante_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the donante. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="administrador-PUTapi-admin-donantes--donante_id-">PUT /api/admin/donantes/{donante}
Edita los datos de un donante. La contraseña es opcional (solo si se quiere cambiar).</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-admin-donantes--donante_id-">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/admin/donantes/1" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/donantes/1"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-admin-donantes--donante_id-">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-admin-donantes--donante_id-" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-PUTapi-admin-donantes--donante_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-admin-donantes--donante_id-"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-admin-donantes--donante_id-" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-admin-donantes--donante_id-">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-PUTapi-admin-donantes--donante_id-" data-method="PUT"
      data-path="api/admin/donantes/{donante_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-admin-donantes--donante_id-', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-admin-donantes--donante_id-"
                    onclick="tryItOut('PUTapi-admin-donantes--donante_id-');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-admin-donantes--donante_id-"
                    onclick="cancelTryOut('PUTapi-admin-donantes--donante_id-');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-admin-donantes--donante_id-"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/admin/donantes/{donante_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-admin-donantes--donante_id-"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-admin-donantes--donante_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-admin-donantes--donante_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>donante_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="donante_id"                data-endpoint="PUTapi-admin-donantes--donante_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the donante. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="PUTapi-admin-donantes--donante_id-"
               value=""
               data-component="body">
    <br>

        </div>
        </form>

                <h1 id="autenticacion">Autenticación</h1>

    

                                <h2 id="autenticacion-POSTapi-registro-donante">POST /api/registro/donante
Crea el usuario (rol donante) y su perfil de donante en una sola operación.</h2>

<p>
</p>



<span id="example-requests-POSTapi-registro-donante">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/registro/donante" \
    --header "Content-Type: multipart/form-data" \
    --header "Accept: application/json" \
    --form "foto=@C:\Users\ruthm\AppData\Local\Temp\phpFC58.tmp" \
    --form "carnet_donante=@C:\Users\ruthm\AppData\Local\Temp\phpFC59.tmp" </code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/registro/donante"
);

const headers = {
    "Content-Type": "multipart/form-data",
    "Accept": "application/json",
};

const body = new FormData();
body.append('foto', document.querySelector('input[name="foto"]').files[0]);
body.append('carnet_donante', document.querySelector('input[name="carnet_donante"]').files[0]);

fetch(url, {
    method: "POST",
    headers,
    body,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-registro-donante">
            <blockquote>
            <p>Ejemplo de respuesta (422):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;validation.required (and 8 more errors)&quot;,
    &quot;errors&quot;: {
        &quot;nombre&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;apellidos&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;email&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;telefono&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;ci&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;fecha_nacimiento&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;sexo&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;tipo_sangre_id&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;password&quot;: [
            &quot;validation.required&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-registro-donante" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-POSTapi-registro-donante"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-registro-donante"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-registro-donante" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-registro-donante">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-POSTapi-registro-donante" data-method="POST"
      data-path="api/registro/donante"
      data-authed="0"
      data-hasfiles="1"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-registro-donante', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-registro-donante"
                    onclick="tryItOut('POSTapi-registro-donante');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-registro-donante"
                    onclick="cancelTryOut('POSTapi-registro-donante');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-registro-donante"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/registro/donante</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-registro-donante"
               value="multipart/form-data"
               data-component="header">
    <br>
<p>Example: <code>multipart/form-data</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-registro-donante"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-registro-donante"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>foto</code></b>&nbsp;&nbsp;
<small>file</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="file" style="display: none"
                              name="foto"                data-endpoint="POSTapi-registro-donante"
               value=""
               data-component="body">
    <br>
<p>validation.image validation.max. Example: <code>C:\Users\ruthm\AppData\Local\Temp\phpFC58.tmp</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>carnet_donante</code></b>&nbsp;&nbsp;
<small>file</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="file" style="display: none"
                              name="carnet_donante"                data-endpoint="POSTapi-registro-donante"
               value=""
               data-component="body">
    <br>
<p>Must be a file. validation.max. Example: <code>C:\Users\ruthm\AppData\Local\Temp\phpFC59.tmp</code></p>
        </div>
        </form>

                    <h2 id="autenticacion-POSTapi-registro-hospital">POST /api/registro/hospital
Crea el usuario (rol hospital) en estado &quot;pendiente&quot;.</h2>

<p>
</p>

<p>No recibe token: debe esperar a que el administrador lo valide.</p>

<span id="example-requests-POSTapi-registro-hospital">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/registro/hospital" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/registro/hospital"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-registro-hospital">
            <blockquote>
            <p>Ejemplo de respuesta (422):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;validation.required (and 9 more errors)&quot;,
    &quot;errors&quot;: {
        &quot;nombre&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;email&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;telefono&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;razon_social&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;nit&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;direccion&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;latitud&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;longitud&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;telefono_contacto&quot;: [
            &quot;validation.required&quot;
        ],
        &quot;password&quot;: [
            &quot;validation.required&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-registro-hospital" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-POSTapi-registro-hospital"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-registro-hospital"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-registro-hospital" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-registro-hospital">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-POSTapi-registro-hospital" data-method="POST"
      data-path="api/registro/hospital"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-registro-hospital', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-registro-hospital"
                    onclick="tryItOut('POSTapi-registro-hospital');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-registro-hospital"
                    onclick="cancelTryOut('POSTapi-registro-hospital');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-registro-hospital"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/registro/hospital</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-registro-hospital"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-registro-hospital"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-registro-hospital"
               value=""
               data-component="body">
    <br>

        </div>
        </form>

                    <h2 id="autenticacion-POSTapi-login">POST /api/login</h2>

<p>
</p>



<span id="example-requests-POSTapi-login">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/login" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"gbailey@example.net\",
    \"password\": \"|]|{+-\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/login"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "gbailey@example.net",
    "password": "|]|{+-"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-login">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;mensaje&quot;: &quot;Correo o contrase&ntilde;a incorrectos.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-login" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-POSTapi-login"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-login"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-login" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-login">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-POSTapi-login" data-method="POST"
      data-path="api/login"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-login', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-login"
                    onclick="tryItOut('POSTapi-login');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-login"
                    onclick="cancelTryOut('POSTapi-login');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-login"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/login</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-login"
               value="gbailey@example.net"
               data-component="body">
    <br>
<p>validation.email. Example: <code>gbailey@example.net</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-login"
               value="|]|{+-"
               data-component="body">
    <br>
<p>Example: <code>|]|{+-</code></p>
        </div>
        </form>

                    <h2 id="autenticacion-POSTapi-contrasena-olvide">POST /api/contrasena/olvide</h2>

<p>
</p>



<span id="example-requests-POSTapi-contrasena-olvide">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/contrasena/olvide" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"gbailey@example.net\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/contrasena/olvide"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "gbailey@example.net"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-contrasena-olvide">
            <blockquote>
            <p>Ejemplo de respuesta (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 5
x-ratelimit-remaining: 4
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;mensaje&quot;: &quot;Si el correo est&aacute; registrado, te enviamos un enlace para crear una contrase&ntilde;a nueva. Revisa tu bandeja de entrada.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-contrasena-olvide" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-POSTapi-contrasena-olvide"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-contrasena-olvide"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-contrasena-olvide" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-contrasena-olvide">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-POSTapi-contrasena-olvide" data-method="POST"
      data-path="api/contrasena/olvide"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-contrasena-olvide', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-contrasena-olvide"
                    onclick="tryItOut('POSTapi-contrasena-olvide');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-contrasena-olvide"
                    onclick="cancelTryOut('POSTapi-contrasena-olvide');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-contrasena-olvide"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/contrasena/olvide</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-contrasena-olvide"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-contrasena-olvide"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-contrasena-olvide"
               value="gbailey@example.net"
               data-component="body">
    <br>
<p>validation.email validation.max. Example: <code>gbailey@example.net</code></p>
        </div>
        </form>

                    <h2 id="autenticacion-POSTapi-contrasena-restablecer">POST /api/contrasena/restablecer</h2>

<p>
</p>



<span id="example-requests-POSTapi-contrasena-restablecer">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/contrasena/restablecer" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"token\": \"architecto\",
    \"email\": \"zbailey@example.net\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/contrasena/restablecer"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "token": "architecto",
    "email": "zbailey@example.net"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-contrasena-restablecer">
            <blockquote>
            <p>Ejemplo de respuesta (422):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 5
x-ratelimit-remaining: 4
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;validation.required&quot;,
    &quot;errors&quot;: {
        &quot;password&quot;: [
            &quot;validation.required&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-contrasena-restablecer" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-POSTapi-contrasena-restablecer"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-contrasena-restablecer"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-contrasena-restablecer" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-contrasena-restablecer">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-POSTapi-contrasena-restablecer" data-method="POST"
      data-path="api/contrasena/restablecer"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-contrasena-restablecer', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-contrasena-restablecer"
                    onclick="tryItOut('POSTapi-contrasena-restablecer');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-contrasena-restablecer"
                    onclick="cancelTryOut('POSTapi-contrasena-restablecer');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-contrasena-restablecer"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/contrasena/restablecer</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-contrasena-restablecer"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-contrasena-restablecer"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="token"                data-endpoint="POSTapi-contrasena-restablecer"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-contrasena-restablecer"
               value="zbailey@example.net"
               data-component="body">
    <br>
<p>validation.email. Example: <code>zbailey@example.net</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-contrasena-restablecer"
               value=""
               data-component="body">
    <br>

        </div>
        </form>

                    <h2 id="autenticacion-GETapi-yo">GET /api/yo   (requiere token)
Devuelve los datos del usuario que inició sesión.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-yo">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/yo" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/yo"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-yo">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-yo" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-yo"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-yo"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-yo" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-yo">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-yo" data-method="GET"
      data-path="api/yo"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-yo', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-yo"
                    onclick="tryItOut('GETapi-yo');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-yo"
                    onclick="cancelTryOut('GETapi-yo');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-yo"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/yo</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-yo"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-yo"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-yo"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="autenticacion-POSTapi-logout">POST /api/logout   (requiere token)
Borra solo el token con el que se hizo la petición.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-logout">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/logout" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/logout"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-logout">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-logout" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-POSTapi-logout"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-logout"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-logout" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-logout">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-POSTapi-logout" data-method="POST"
      data-path="api/logout"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-logout', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-logout"
                    onclick="tryItOut('POSTapi-logout');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-logout"
                    onclick="cancelTryOut('POSTapi-logout');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-logout"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/logout</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-logout"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-logout"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-logout"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                <h1 id="citas-donaciones-y-campanas">Citas, donaciones y campañas</h1>

    

                                <h2 id="citas-donaciones-y-campanas-GETapi-donante-citas">GET api/donante/citas</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-donante-citas">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/donante/citas" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/donante/citas"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-donante-citas">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-donante-citas" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-donante-citas"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-donante-citas"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-donante-citas" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-donante-citas">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-donante-citas" data-method="GET"
      data-path="api/donante/citas"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-donante-citas', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-donante-citas"
                    onclick="tryItOut('GETapi-donante-citas');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-donante-citas"
                    onclick="cancelTryOut('GETapi-donante-citas');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-donante-citas"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/donante/citas</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-donante-citas"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-donante-citas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-donante-citas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="citas-donaciones-y-campanas-POSTapi-donante-citas">POST api/donante/citas</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-donante-citas">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/donante/citas" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"solicitud_id\": 16,
    \"campana_id\": 16,
    \"fecha_hora\": \"2052-12-27\",
    \"observaciones\": \"n\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/donante/citas"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "solicitud_id": 16,
    "campana_id": 16,
    "fecha_hora": "2052-12-27",
    "observaciones": "n"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-donante-citas">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-donante-citas" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-POSTapi-donante-citas"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-donante-citas"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-donante-citas" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-donante-citas">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-POSTapi-donante-citas" data-method="POST"
      data-path="api/donante/citas"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-donante-citas', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-donante-citas"
                    onclick="tryItOut('POSTapi-donante-citas');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-donante-citas"
                    onclick="cancelTryOut('POSTapi-donante-citas');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-donante-citas"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/donante/citas</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-donante-citas"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-donante-citas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-donante-citas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>solicitud_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="solicitud_id"                data-endpoint="POSTapi-donante-citas"
               value="16"
               data-component="body">
    <br>
<p>This field is required when <code>campana_id</code> is not present. Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>campana_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="campana_id"                data-endpoint="POSTapi-donante-citas"
               value="16"
               data-component="body">
    <br>
<p>This field is required when <code>solicitud_id</code> is not present. Must match an existing stored value. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>fecha_hora</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="fecha_hora"                data-endpoint="POSTapi-donante-citas"
               value="2052-12-27"
               data-component="body">
    <br>
<p>validation.date validation.after. Example: <code>2052-12-27</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>observaciones</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="observaciones"                data-endpoint="POSTapi-donante-citas"
               value="n"
               data-component="body">
    <br>
<p>validation.max. Example: <code>n</code></p>
        </div>
        </form>

                    <h2 id="citas-donaciones-y-campanas-PATCHapi-donante-citas--cita--cancelar">PATCH api/donante/citas/{cita}/cancelar</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PATCHapi-donante-citas--cita--cancelar">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://localhost:8000/api/donante/citas/564/cancelar" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/donante/citas/564/cancelar"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PATCH",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-donante-citas--cita--cancelar">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-donante-citas--cita--cancelar" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-PATCHapi-donante-citas--cita--cancelar"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-donante-citas--cita--cancelar"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-donante-citas--cita--cancelar" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-donante-citas--cita--cancelar">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-PATCHapi-donante-citas--cita--cancelar" data-method="PATCH"
      data-path="api/donante/citas/{cita}/cancelar"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-donante-citas--cita--cancelar', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-donante-citas--cita--cancelar"
                    onclick="tryItOut('PATCHapi-donante-citas--cita--cancelar');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-donante-citas--cita--cancelar"
                    onclick="cancelTryOut('PATCHapi-donante-citas--cita--cancelar');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-donante-citas--cita--cancelar"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/donante/citas/{cita}/cancelar</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-donante-citas--cita--cancelar"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-donante-citas--cita--cancelar"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-donante-citas--cita--cancelar"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>cita</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="cita"                data-endpoint="PATCHapi-donante-citas--cita--cancelar"
               value="564"
               data-component="url">
    <br>
<p>The cita. Example: <code>564</code></p>
            </div>
                    </form>

                    <h2 id="citas-donaciones-y-campanas-GETapi-hospital-citas">GET api/hospital/citas</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-hospital-citas">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/hospital/citas" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/citas"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-hospital-citas">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-hospital-citas" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-hospital-citas"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-hospital-citas"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-hospital-citas" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-hospital-citas">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-hospital-citas" data-method="GET"
      data-path="api/hospital/citas"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-hospital-citas', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-hospital-citas"
                    onclick="tryItOut('GETapi-hospital-citas');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-hospital-citas"
                    onclick="cancelTryOut('GETapi-hospital-citas');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-hospital-citas"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/hospital/citas</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-hospital-citas"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-hospital-citas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-hospital-citas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="citas-donaciones-y-campanas-PATCHapi-hospital-citas--cita--asistencia">PATCH api/hospital/citas/{cita}/asistencia</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PATCHapi-hospital-citas--cita--asistencia">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://localhost:8000/api/hospital/citas/564/asistencia" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"estado\": \"asistio\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/citas/564/asistencia"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "estado": "asistio"
};

fetch(url, {
    method: "PATCH",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-hospital-citas--cita--asistencia">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-hospital-citas--cita--asistencia" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-PATCHapi-hospital-citas--cita--asistencia"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-hospital-citas--cita--asistencia"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-hospital-citas--cita--asistencia" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-hospital-citas--cita--asistencia">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-PATCHapi-hospital-citas--cita--asistencia" data-method="PATCH"
      data-path="api/hospital/citas/{cita}/asistencia"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-hospital-citas--cita--asistencia', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-hospital-citas--cita--asistencia"
                    onclick="tryItOut('PATCHapi-hospital-citas--cita--asistencia');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-hospital-citas--cita--asistencia"
                    onclick="cancelTryOut('PATCHapi-hospital-citas--cita--asistencia');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-hospital-citas--cita--asistencia"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/hospital/citas/{cita}/asistencia</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-hospital-citas--cita--asistencia"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-hospital-citas--cita--asistencia"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-hospital-citas--cita--asistencia"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>cita</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="cita"                data-endpoint="PATCHapi-hospital-citas--cita--asistencia"
               value="564"
               data-component="url">
    <br>
<p>The cita. Example: <code>564</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>estado</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="estado"                data-endpoint="PATCHapi-hospital-citas--cita--asistencia"
               value="asistio"
               data-component="body">
    <br>
<p>Example: <code>asistio</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>asistio</code></li> <li><code>no_asistio</code></li></ul>
        </div>
        </form>

                    <h2 id="citas-donaciones-y-campanas-PATCHapi-hospital-citas--cita--cancelar">PATCH api/hospital/citas/{cita}/cancelar</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PATCHapi-hospital-citas--cita--cancelar">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://localhost:8000/api/hospital/citas/564/cancelar" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/citas/564/cancelar"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PATCH",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-hospital-citas--cita--cancelar">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-hospital-citas--cita--cancelar" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-PATCHapi-hospital-citas--cita--cancelar"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-hospital-citas--cita--cancelar"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-hospital-citas--cita--cancelar" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-hospital-citas--cita--cancelar">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-PATCHapi-hospital-citas--cita--cancelar" data-method="PATCH"
      data-path="api/hospital/citas/{cita}/cancelar"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-hospital-citas--cita--cancelar', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-hospital-citas--cita--cancelar"
                    onclick="tryItOut('PATCHapi-hospital-citas--cita--cancelar');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-hospital-citas--cita--cancelar"
                    onclick="cancelTryOut('PATCHapi-hospital-citas--cita--cancelar');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-hospital-citas--cita--cancelar"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/hospital/citas/{cita}/cancelar</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-hospital-citas--cita--cancelar"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-hospital-citas--cita--cancelar"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-hospital-citas--cita--cancelar"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>cita</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="cita"                data-endpoint="PATCHapi-hospital-citas--cita--cancelar"
               value="564"
               data-component="url">
    <br>
<p>The cita. Example: <code>564</code></p>
            </div>
                    </form>

                    <h2 id="citas-donaciones-y-campanas-POSTapi-hospital-citas--cita--donacion">POST api/hospital/citas/{cita}/donacion</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-hospital-citas--cita--donacion">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/hospital/citas/564/donacion" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"volumen_ml\": 2,
    \"observaciones\": \"n\",
    \"tipo\": \"plaquetas\",
    \"atendido_por\": \"g\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/citas/564/donacion"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "volumen_ml": 2,
    "observaciones": "n",
    "tipo": "plaquetas",
    "atendido_por": "g"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-hospital-citas--cita--donacion">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-hospital-citas--cita--donacion" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-POSTapi-hospital-citas--cita--donacion"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-hospital-citas--cita--donacion"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-hospital-citas--cita--donacion" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-hospital-citas--cita--donacion">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-POSTapi-hospital-citas--cita--donacion" data-method="POST"
      data-path="api/hospital/citas/{cita}/donacion"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-hospital-citas--cita--donacion', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-hospital-citas--cita--donacion"
                    onclick="tryItOut('POSTapi-hospital-citas--cita--donacion');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-hospital-citas--cita--donacion"
                    onclick="cancelTryOut('POSTapi-hospital-citas--cita--donacion');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-hospital-citas--cita--donacion"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/hospital/citas/{cita}/donacion</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-hospital-citas--cita--donacion"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-hospital-citas--cita--donacion"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-hospital-citas--cita--donacion"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>cita</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="cita"                data-endpoint="POSTapi-hospital-citas--cita--donacion"
               value="564"
               data-component="url">
    <br>
<p>The cita. Example: <code>564</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>volumen_ml</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="volumen_ml"                data-endpoint="POSTapi-hospital-citas--cita--donacion"
               value="2"
               data-component="body">
    <br>
<p>validation.between. Example: <code>2</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>observaciones</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="observaciones"                data-endpoint="POSTapi-hospital-citas--cita--donacion"
               value="n"
               data-component="body">
    <br>
<p>validation.max. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tipo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tipo"                data-endpoint="POSTapi-hospital-citas--cita--donacion"
               value="plaquetas"
               data-component="body">
    <br>
<p>Opcionales (los usa el historial del donante): si no se envían, queda "sangre total" y sin nombre. Example: <code>plaquetas</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>sangre_total</code></li> <li><code>plaquetas</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>atendido_por</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="atendido_por"                data-endpoint="POSTapi-hospital-citas--cita--donacion"
               value="g"
               data-component="body">
    <br>
<p>validation.max. Example: <code>g</code></p>
        </div>
        </form>

                    <h2 id="citas-donaciones-y-campanas-GETapi-hospital-donaciones">GET api/hospital/donaciones</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-hospital-donaciones">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/hospital/donaciones" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/donaciones"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-hospital-donaciones">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-hospital-donaciones" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-hospital-donaciones"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-hospital-donaciones"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-hospital-donaciones" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-hospital-donaciones">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-hospital-donaciones" data-method="GET"
      data-path="api/hospital/donaciones"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-hospital-donaciones', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-hospital-donaciones"
                    onclick="tryItOut('GETapi-hospital-donaciones');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-hospital-donaciones"
                    onclick="cancelTryOut('GETapi-hospital-donaciones');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-hospital-donaciones"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/hospital/donaciones</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-hospital-donaciones"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-hospital-donaciones"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-hospital-donaciones"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="citas-donaciones-y-campanas-GETapi-hospital-campanas">GET api/hospital/campanas</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-hospital-campanas">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/hospital/campanas" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/campanas"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-hospital-campanas">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-hospital-campanas" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-hospital-campanas"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-hospital-campanas"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-hospital-campanas" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-hospital-campanas">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-hospital-campanas" data-method="GET"
      data-path="api/hospital/campanas"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-hospital-campanas', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-hospital-campanas"
                    onclick="tryItOut('GETapi-hospital-campanas');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-hospital-campanas"
                    onclick="cancelTryOut('GETapi-hospital-campanas');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-hospital-campanas"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/hospital/campanas</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-hospital-campanas"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-hospital-campanas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-hospital-campanas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="citas-donaciones-y-campanas-POSTapi-hospital-campanas">POST api/hospital/campanas</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-hospital-campanas">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/hospital/campanas" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/campanas"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-hospital-campanas">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-hospital-campanas" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-POSTapi-hospital-campanas"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-hospital-campanas"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-hospital-campanas" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-hospital-campanas">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-POSTapi-hospital-campanas" data-method="POST"
      data-path="api/hospital/campanas"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-hospital-campanas', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-hospital-campanas"
                    onclick="tryItOut('POSTapi-hospital-campanas');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-hospital-campanas"
                    onclick="cancelTryOut('POSTapi-hospital-campanas');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-hospital-campanas"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/hospital/campanas</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-hospital-campanas"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-hospital-campanas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-hospital-campanas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="citas-donaciones-y-campanas-GETapi-hospital-campanas--id-">GET api/hospital/campanas/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-hospital-campanas--id-">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/hospital/campanas/architecto" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/campanas/architecto"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-hospital-campanas--id-">
            <blockquote>
            <p>Ejemplo de respuesta (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;The route api/hospital/campanas/architecto could not be found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-hospital-campanas--id-" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-hospital-campanas--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-hospital-campanas--id-"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-hospital-campanas--id-" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-hospital-campanas--id-">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-hospital-campanas--id-" data-method="GET"
      data-path="api/hospital/campanas/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-hospital-campanas--id-', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-hospital-campanas--id-"
                    onclick="tryItOut('GETapi-hospital-campanas--id-');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-hospital-campanas--id-"
                    onclick="cancelTryOut('GETapi-hospital-campanas--id-');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-hospital-campanas--id-"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/hospital/campanas/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-hospital-campanas--id-"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-hospital-campanas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-hospital-campanas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-hospital-campanas--id-"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the campana. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="citas-donaciones-y-campanas-PUTapi-hospital-campanas--id-">PUT api/hospital/campanas/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-hospital-campanas--id-">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/hospital/campanas/architecto" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/campanas/architecto"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-hospital-campanas--id-">
            <blockquote>
            <p>Ejemplo de respuesta (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;The route api/hospital/campanas/architecto could not be found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-hospital-campanas--id-" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-PUTapi-hospital-campanas--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-hospital-campanas--id-"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-hospital-campanas--id-" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-hospital-campanas--id-">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-PUTapi-hospital-campanas--id-" data-method="PUT"
      data-path="api/hospital/campanas/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-hospital-campanas--id-', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-hospital-campanas--id-"
                    onclick="tryItOut('PUTapi-hospital-campanas--id-');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-hospital-campanas--id-"
                    onclick="cancelTryOut('PUTapi-hospital-campanas--id-');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-hospital-campanas--id-"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/hospital/campanas/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/hospital/campanas/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-hospital-campanas--id-"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-hospital-campanas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-hospital-campanas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-hospital-campanas--id-"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the campana. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="citas-donaciones-y-campanas-DELETEapi-hospital-campanas--id-">DELETE api/hospital/campanas/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-hospital-campanas--id-">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/hospital/campanas/architecto" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/campanas/architecto"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-hospital-campanas--id-">
            <blockquote>
            <p>Ejemplo de respuesta (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;The route api/hospital/campanas/architecto could not be found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-hospital-campanas--id-" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-DELETEapi-hospital-campanas--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-hospital-campanas--id-"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-hospital-campanas--id-" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-hospital-campanas--id-">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-DELETEapi-hospital-campanas--id-" data-method="DELETE"
      data-path="api/hospital/campanas/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-hospital-campanas--id-', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-hospital-campanas--id-"
                    onclick="tryItOut('DELETEapi-hospital-campanas--id-');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-hospital-campanas--id-"
                    onclick="cancelTryOut('DELETEapi-hospital-campanas--id-');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-hospital-campanas--id-"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/hospital/campanas/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-hospital-campanas--id-"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-hospital-campanas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-hospital-campanas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-hospital-campanas--id-"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the campana. Example: <code>architecto</code></p>
            </div>
                    </form>

                <h1 id="donantes">Donantes</h1>

    

                                <h2 id="donantes-GETapi-donante-perfil">GET /api/donante/perfil
Datos del donante con su tipo de sangre, su edad y si puede donar hoy.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-donante-perfil">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/donante/perfil" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/donante/perfil"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-donante-perfil">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-donante-perfil" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-donante-perfil"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-donante-perfil"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-donante-perfil" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-donante-perfil">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-donante-perfil" data-method="GET"
      data-path="api/donante/perfil"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-donante-perfil', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-donante-perfil"
                    onclick="tryItOut('GETapi-donante-perfil');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-donante-perfil"
                    onclick="cancelTryOut('GETapi-donante-perfil');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-donante-perfil"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/donante/perfil</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-donante-perfil"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-donante-perfil"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-donante-perfil"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="donantes-PUTapi-donante-perfil">PUT /api/donante/perfil
Edita los datos del donante. Solo cambia los campos que se envían.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-donante-perfil">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/donante/perfil" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nombre\": \"b\",
    \"telefono\": \"ngzmiyvd\",
    \"apellidos\": \"l\",
    \"fecha_nacimiento\": \"1992-06-01\",
    \"sexo\": \"F\",
    \"peso_kg\": 7,
    \"direccion\": \"z\",
    \"zona\": \"m\",
    \"latitud\": -90,
    \"longitud\": -180,
    \"disponible\": true,
    \"distancia_maxima_km\": 2,
    \"avisos_correo\": true
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/donante/perfil"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nombre": "b",
    "telefono": "ngzmiyvd",
    "apellidos": "l",
    "fecha_nacimiento": "1992-06-01",
    "sexo": "F",
    "peso_kg": 7,
    "direccion": "z",
    "zona": "m",
    "latitud": -90,
    "longitud": -180,
    "disponible": true,
    "distancia_maxima_km": 2,
    "avisos_correo": true
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-donante-perfil">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-donante-perfil" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-PUTapi-donante-perfil"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-donante-perfil"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-donante-perfil" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-donante-perfil">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-PUTapi-donante-perfil" data-method="PUT"
      data-path="api/donante/perfil"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-donante-perfil', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-donante-perfil"
                    onclick="tryItOut('PUTapi-donante-perfil');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-donante-perfil"
                    onclick="cancelTryOut('PUTapi-donante-perfil');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-donante-perfil"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/donante/perfil</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-donante-perfil"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-donante-perfil"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-donante-perfil"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nombre</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nombre"                data-endpoint="PUTapi-donante-perfil"
               value="b"
               data-component="body">
    <br>
<p>Must match the regex /^[\pL\s'.-]+$/u. validation.max. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>telefono</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="telefono"                data-endpoint="PUTapi-donante-perfil"
               value="ngzmiyvd"
               data-component="body">
    <br>
<p>Must match the regex /^[0-9]+$/. validation.between. Example: <code>ngzmiyvd</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>apellidos</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="apellidos"                data-endpoint="PUTapi-donante-perfil"
               value="l"
               data-component="body">
    <br>
<p>Must match the regex /^[\pL\s'.-]+$/u. validation.max. Example: <code>l</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tipo_sangre_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tipo_sangre_id"                data-endpoint="PUTapi-donante-perfil"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>fecha_nacimiento</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="fecha_nacimiento"                data-endpoint="PUTapi-donante-perfil"
               value="1992-06-01"
               data-component="body">
    <br>
<p>validation.date validation.before_or_equal validation.after_or_equal. Example: <code>1992-06-01</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>sexo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sexo"                data-endpoint="PUTapi-donante-perfil"
               value="F"
               data-component="body">
    <br>
<p>Example: <code>F</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>F</code></li> <li><code>M</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>peso_kg</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="peso_kg"                data-endpoint="PUTapi-donante-perfil"
               value="7"
               data-component="body">
    <br>
<p>validation.min validation.max. Example: <code>7</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>direccion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="direccion"                data-endpoint="PUTapi-donante-perfil"
               value="z"
               data-component="body">
    <br>
<p>validation.max. Example: <code>z</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>zona</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="zona"                data-endpoint="PUTapi-donante-perfil"
               value="m"
               data-component="body">
    <br>
<p>validation.max. Example: <code>m</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>latitud</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="latitud"                data-endpoint="PUTapi-donante-perfil"
               value="-90"
               data-component="body">
    <br>
<p>This field is required when <code>longitud</code> is present. validation.between. Example: <code>-90</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>longitud</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="longitud"                data-endpoint="PUTapi-donante-perfil"
               value="-180"
               data-component="body">
    <br>
<p>This field is required when <code>latitud</code> is present. validation.between. Example: <code>-180</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>disponible</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-donante-perfil" style="display: none">
            <input type="radio" name="disponible"
                   value="true"
                   data-endpoint="PUTapi-donante-perfil"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-donante-perfil" style="display: none">
            <input type="radio" name="disponible"
                   value="false"
                   data-endpoint="PUTapi-donante-perfil"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>distancia_maxima_km</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="distancia_maxima_km"                data-endpoint="PUTapi-donante-perfil"
               value="2"
               data-component="body">
    <br>
<p>validation.between. Example: <code>2</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>avisos_correo</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-donante-perfil" style="display: none">
            <input type="radio" name="avisos_correo"
                   value="true"
                   data-endpoint="PUTapi-donante-perfil"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-donante-perfil" style="display: none">
            <input type="radio" name="avisos_correo"
                   value="false"
                   data-endpoint="PUTapi-donante-perfil"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
        </form>

                    <h2 id="donantes-GETapi-donante-puedo-donar">GET /api/donante/puedo-donar
Aplica la regla de los 3 meses con Donante::puedeDonarHoy().</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-donante-puedo-donar">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/donante/puedo-donar" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/donante/puedo-donar"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-donante-puedo-donar">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-donante-puedo-donar" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-donante-puedo-donar"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-donante-puedo-donar"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-donante-puedo-donar" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-donante-puedo-donar">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-donante-puedo-donar" data-method="GET"
      data-path="api/donante/puedo-donar"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-donante-puedo-donar', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-donante-puedo-donar"
                    onclick="tryItOut('GETapi-donante-puedo-donar');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-donante-puedo-donar"
                    onclick="cancelTryOut('GETapi-donante-puedo-donar');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-donante-puedo-donar"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/donante/puedo-donar</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-donante-puedo-donar"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-donante-puedo-donar"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-donante-puedo-donar"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="donantes-GETapi-donante-historial">GET /api/donante/historial
Donaciones del donante (la más reciente primero) y su insignia &quot;Héroe nivel X&quot;.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Las donaciones anuladas se muestran, pero no cuentan para la insignia.</p>

<span id="example-requests-GETapi-donante-historial">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/donante/historial" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/donante/historial"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-donante-historial">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-donante-historial" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-donante-historial"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-donante-historial"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-donante-historial" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-donante-historial">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-donante-historial" data-method="GET"
      data-path="api/donante/historial"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-donante-historial', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-donante-historial"
                    onclick="tryItOut('GETapi-donante-historial');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-donante-historial"
                    onclick="cancelTryOut('GETapi-donante-historial');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-donante-historial"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/donante/historial</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-donante-historial"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-donante-historial"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-donante-historial"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="donantes-GETapi-donante-puntos-cercanos">GET /api/donante/puntos-cercanos
&quot;Puntos de donación cerca&quot;: campañas próximas con cupos libres, ordenadas por distancia.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Solo se muestran las que están dentro de la distancia máxima que eligió el donante.
Si el donante no marcó su ubicación, se muestran las más próximas en fecha (sin distancia).</p>

<span id="example-requests-GETapi-donante-puntos-cercanos">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/donante/puntos-cercanos" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/donante/puntos-cercanos"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-donante-puntos-cercanos">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-donante-puntos-cercanos" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-donante-puntos-cercanos"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-donante-puntos-cercanos"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-donante-puntos-cercanos" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-donante-puntos-cercanos">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-donante-puntos-cercanos" data-method="GET"
      data-path="api/donante/puntos-cercanos"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-donante-puntos-cercanos', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-donante-puntos-cercanos"
                    onclick="tryItOut('GETapi-donante-puntos-cercanos');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-donante-puntos-cercanos"
                    onclick="cancelTryOut('GETapi-donante-puntos-cercanos');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-donante-puntos-cercanos"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/donante/puntos-cercanos</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-donante-puntos-cercanos"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-donante-puntos-cercanos"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-donante-puntos-cercanos"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="donantes-GETapi-donante-donaciones--donacion--certificado">GET /api/donante/donaciones/{donacion}/certificado
Certificado en PDF de una donación válida del propio donante.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-donante-donaciones--donacion--certificado">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/donante/donaciones/564/certificado" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/donante/donaciones/564/certificado"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-donante-donaciones--donacion--certificado">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-donante-donaciones--donacion--certificado" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-donante-donaciones--donacion--certificado"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-donante-donaciones--donacion--certificado"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-donante-donaciones--donacion--certificado" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-donante-donaciones--donacion--certificado">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-donante-donaciones--donacion--certificado" data-method="GET"
      data-path="api/donante/donaciones/{donacion}/certificado"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-donante-donaciones--donacion--certificado', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-donante-donaciones--donacion--certificado"
                    onclick="tryItOut('GETapi-donante-donaciones--donacion--certificado');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-donante-donaciones--donacion--certificado"
                    onclick="cancelTryOut('GETapi-donante-donaciones--donacion--certificado');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-donante-donaciones--donacion--certificado"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/donante/donaciones/{donacion}/certificado</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-donante-donaciones--donacion--certificado"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-donante-donaciones--donacion--certificado"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-donante-donaciones--donacion--certificado"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>donacion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="donacion"                data-endpoint="GETapi-donante-donaciones--donacion--certificado"
               value="564"
               data-component="url">
    <br>
<p>Example: <code>564</code></p>
            </div>
                    </form>

                    <h2 id="donantes-GETapi-donante-solicitudes">GET api/donante/solicitudes</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-donante-solicitudes">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/donante/solicitudes" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/donante/solicitudes"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-donante-solicitudes">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-donante-solicitudes" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-donante-solicitudes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-donante-solicitudes"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-donante-solicitudes" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-donante-solicitudes">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-donante-solicitudes" data-method="GET"
      data-path="api/donante/solicitudes"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-donante-solicitudes', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-donante-solicitudes"
                    onclick="tryItOut('GETapi-donante-solicitudes');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-donante-solicitudes"
                    onclick="cancelTryOut('GETapi-donante-solicitudes');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-donante-solicitudes"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/donante/solicitudes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-donante-solicitudes"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-donante-solicitudes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-donante-solicitudes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="donantes-GETapi-donante-campanas">GET api/donante/campanas</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-donante-campanas">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/donante/campanas" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/donante/campanas"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-donante-campanas">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-donante-campanas" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-donante-campanas"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-donante-campanas"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-donante-campanas" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-donante-campanas">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-donante-campanas" data-method="GET"
      data-path="api/donante/campanas"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-donante-campanas', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-donante-campanas"
                    onclick="tryItOut('GETapi-donante-campanas');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-donante-campanas"
                    onclick="cancelTryOut('GETapi-donante-campanas');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-donante-campanas"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/donante/campanas</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-donante-campanas"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-donante-campanas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-donante-campanas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                <h1 id="general">General</h1>

    

                                <h2 id="general-GETapi-estado">GET api/estado</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-estado">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/estado" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/estado"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-estado">
            <blockquote>
            <p>Ejemplo de respuesta (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;sistema&quot;: &quot;DonaVida API&quot;,
    &quot;estado&quot;: &quot;funcionando&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-estado" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-estado"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-estado"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-estado" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-estado">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-estado" data-method="GET"
      data-path="api/estado"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-estado', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-estado"
                    onclick="tryItOut('GETapi-estado');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-estado"
                    onclick="cancelTryOut('GETapi-estado');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-estado"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/estado</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-estado"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-estado"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-estado"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="general-GETapi-tipos-sangre">GET api/tipos-sangre</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-tipos-sangre">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/tipos-sangre" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/tipos-sangre"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-tipos-sangre">
            <blockquote>
            <p>Ejemplo de respuesta (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 1,
        &quot;codigo&quot;: &quot;O-&quot;,
        &quot;grupo&quot;: &quot;O&quot;,
        &quot;factor_rh&quot;: &quot;-&quot;,
        &quot;puede_recibir_de&quot;: [
            &quot;O-&quot;
        ],
        &quot;descripcion&quot;: &quot;Donante universal&quot;,
        &quot;created_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;
    },
    {
        &quot;id&quot;: 2,
        &quot;codigo&quot;: &quot;O+&quot;,
        &quot;grupo&quot;: &quot;O&quot;,
        &quot;factor_rh&quot;: &quot;+&quot;,
        &quot;puede_recibir_de&quot;: [
            &quot;O+&quot;,
            &quot;O-&quot;
        ],
        &quot;descripcion&quot;: null,
        &quot;created_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;
    },
    {
        &quot;id&quot;: 3,
        &quot;codigo&quot;: &quot;A-&quot;,
        &quot;grupo&quot;: &quot;A&quot;,
        &quot;factor_rh&quot;: &quot;-&quot;,
        &quot;puede_recibir_de&quot;: [
            &quot;A-&quot;,
            &quot;O-&quot;
        ],
        &quot;descripcion&quot;: null,
        &quot;created_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;
    },
    {
        &quot;id&quot;: 4,
        &quot;codigo&quot;: &quot;A+&quot;,
        &quot;grupo&quot;: &quot;A&quot;,
        &quot;factor_rh&quot;: &quot;+&quot;,
        &quot;puede_recibir_de&quot;: [
            &quot;A+&quot;,
            &quot;A-&quot;,
            &quot;O+&quot;,
            &quot;O-&quot;
        ],
        &quot;descripcion&quot;: null,
        &quot;created_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;
    },
    {
        &quot;id&quot;: 5,
        &quot;codigo&quot;: &quot;B-&quot;,
        &quot;grupo&quot;: &quot;B&quot;,
        &quot;factor_rh&quot;: &quot;-&quot;,
        &quot;puede_recibir_de&quot;: [
            &quot;B-&quot;,
            &quot;O-&quot;
        ],
        &quot;descripcion&quot;: null,
        &quot;created_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;
    },
    {
        &quot;id&quot;: 6,
        &quot;codigo&quot;: &quot;B+&quot;,
        &quot;grupo&quot;: &quot;B&quot;,
        &quot;factor_rh&quot;: &quot;+&quot;,
        &quot;puede_recibir_de&quot;: [
            &quot;B+&quot;,
            &quot;B-&quot;,
            &quot;O+&quot;,
            &quot;O-&quot;
        ],
        &quot;descripcion&quot;: null,
        &quot;created_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;
    },
    {
        &quot;id&quot;: 7,
        &quot;codigo&quot;: &quot;AB-&quot;,
        &quot;grupo&quot;: &quot;AB&quot;,
        &quot;factor_rh&quot;: &quot;-&quot;,
        &quot;puede_recibir_de&quot;: [
            &quot;AB-&quot;,
            &quot;A-&quot;,
            &quot;B-&quot;,
            &quot;O-&quot;
        ],
        &quot;descripcion&quot;: null,
        &quot;created_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;
    },
    {
        &quot;id&quot;: 8,
        &quot;codigo&quot;: &quot;AB+&quot;,
        &quot;grupo&quot;: &quot;AB&quot;,
        &quot;factor_rh&quot;: &quot;+&quot;,
        &quot;puede_recibir_de&quot;: [
            &quot;AB+&quot;,
            &quot;AB-&quot;,
            &quot;A+&quot;,
            &quot;A-&quot;,
            &quot;B+&quot;,
            &quot;B-&quot;,
            &quot;O+&quot;,
            &quot;O-&quot;
        ],
        &quot;descripcion&quot;: &quot;Receptor universal&quot;,
        &quot;created_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-28T02:49:22.000000Z&quot;
    }
]</code>
 </pre>
    </span>
<span id="execution-results-GETapi-tipos-sangre" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-tipos-sangre"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-tipos-sangre"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-tipos-sangre" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-tipos-sangre">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-tipos-sangre" data-method="GET"
      data-path="api/tipos-sangre"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-tipos-sangre', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-tipos-sangre"
                    onclick="tryItOut('GETapi-tipos-sangre');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-tipos-sangre"
                    onclick="cancelTryOut('GETapi-tipos-sangre');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-tipos-sangre"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/tipos-sangre</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-tipos-sangre"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-tipos-sangre"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-tipos-sangre"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                <h1 id="hospitales-y-solicitudes">Hospitales y solicitudes</h1>

    

                                <h2 id="hospitales-y-solicitudes-GETapi-hospital-perfil">GET api/hospital/perfil</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-hospital-perfil">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/hospital/perfil" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/perfil"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-hospital-perfil">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-hospital-perfil" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-hospital-perfil"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-hospital-perfil"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-hospital-perfil" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-hospital-perfil">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-hospital-perfil" data-method="GET"
      data-path="api/hospital/perfil"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-hospital-perfil', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-hospital-perfil"
                    onclick="tryItOut('GETapi-hospital-perfil');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-hospital-perfil"
                    onclick="cancelTryOut('GETapi-hospital-perfil');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-hospital-perfil"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/hospital/perfil</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-hospital-perfil"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-hospital-perfil"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-hospital-perfil"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="hospitales-y-solicitudes-PUTapi-hospital-perfil">PUT api/hospital/perfil</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-hospital-perfil">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/hospital/perfil" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"razon_social\": \"b\",
    \"direccion\": \"n\",
    \"zona\": \"g\",
    \"latitud\": -89,
    \"longitud\": -180,
    \"telefono_contacto\": \"iyvdljnikhwaykcm\",
    \"whatsapp\": \"36425593142326$\\/D\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/perfil"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "razon_social": "b",
    "direccion": "n",
    "zona": "g",
    "latitud": -89,
    "longitud": -180,
    "telefono_contacto": "iyvdljnikhwaykcm",
    "whatsapp": "36425593142326$\/D"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-hospital-perfil">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-hospital-perfil" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-PUTapi-hospital-perfil"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-hospital-perfil"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-hospital-perfil" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-hospital-perfil">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-PUTapi-hospital-perfil" data-method="PUT"
      data-path="api/hospital/perfil"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-hospital-perfil', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-hospital-perfil"
                    onclick="tryItOut('PUTapi-hospital-perfil');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-hospital-perfil"
                    onclick="cancelTryOut('PUTapi-hospital-perfil');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-hospital-perfil"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/hospital/perfil</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-hospital-perfil"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-hospital-perfil"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-hospital-perfil"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>razon_social</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="razon_social"                data-endpoint="PUTapi-hospital-perfil"
               value="b"
               data-component="body">
    <br>
<p>validation.max. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>direccion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="direccion"                data-endpoint="PUTapi-hospital-perfil"
               value="n"
               data-component="body">
    <br>
<p>validation.max. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>zona</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="zona"                data-endpoint="PUTapi-hospital-perfil"
               value="g"
               data-component="body">
    <br>
<p>validation.max. Example: <code>g</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>latitud</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="latitud"                data-endpoint="PUTapi-hospital-perfil"
               value="-89"
               data-component="body">
    <br>
<p>This field is required when <code>longitud</code> is present. validation.between. Example: <code>-89</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>longitud</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="longitud"                data-endpoint="PUTapi-hospital-perfil"
               value="-180"
               data-component="body">
    <br>
<p>This field is required when <code>latitud</code> is present. validation.between. Example: <code>-180</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>telefono_contacto</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="telefono_contacto"                data-endpoint="PUTapi-hospital-perfil"
               value="iyvdljnikhwaykcm"
               data-component="body">
    <br>
<p>validation.max. Example: <code>iyvdljnikhwaykcm</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>whatsapp</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="whatsapp"                data-endpoint="PUTapi-hospital-perfil"
               value="36425593142326$/D"
               data-component="body">
    <br>
<p>Must match the regex /^[1-9][0-9]{7,14}$/D. Example: <code>36425593142326$/D</code></p>
        </div>
        </form>

                    <h2 id="hospitales-y-solicitudes-GETapi-hospital-solicitudes--solicitud--donantes-compatibles">GET api/hospital/solicitudes/{solicitud}/donantes-compatibles</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-hospital-solicitudes--solicitud--donantes-compatibles">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/hospital/solicitudes/564/donantes-compatibles" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/solicitudes/564/donantes-compatibles"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-hospital-solicitudes--solicitud--donantes-compatibles">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-hospital-solicitudes--solicitud--donantes-compatibles" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-hospital-solicitudes--solicitud--donantes-compatibles"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-hospital-solicitudes--solicitud--donantes-compatibles"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-hospital-solicitudes--solicitud--donantes-compatibles" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-hospital-solicitudes--solicitud--donantes-compatibles">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-hospital-solicitudes--solicitud--donantes-compatibles" data-method="GET"
      data-path="api/hospital/solicitudes/{solicitud}/donantes-compatibles"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-hospital-solicitudes--solicitud--donantes-compatibles', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-hospital-solicitudes--solicitud--donantes-compatibles"
                    onclick="tryItOut('GETapi-hospital-solicitudes--solicitud--donantes-compatibles');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-hospital-solicitudes--solicitud--donantes-compatibles"
                    onclick="cancelTryOut('GETapi-hospital-solicitudes--solicitud--donantes-compatibles');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-hospital-solicitudes--solicitud--donantes-compatibles"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/hospital/solicitudes/{solicitud}/donantes-compatibles</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-hospital-solicitudes--solicitud--donantes-compatibles"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-hospital-solicitudes--solicitud--donantes-compatibles"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-hospital-solicitudes--solicitud--donantes-compatibles"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>solicitud</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="solicitud"                data-endpoint="GETapi-hospital-solicitudes--solicitud--donantes-compatibles"
               value="564"
               data-component="url">
    <br>
<p>Example: <code>564</code></p>
            </div>
                    </form>

                    <h2 id="hospitales-y-solicitudes-GETapi-hospital-solicitudes">GET api/hospital/solicitudes</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-hospital-solicitudes">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/hospital/solicitudes" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/solicitudes"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-hospital-solicitudes">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-hospital-solicitudes" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-hospital-solicitudes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-hospital-solicitudes"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-hospital-solicitudes" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-hospital-solicitudes">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-hospital-solicitudes" data-method="GET"
      data-path="api/hospital/solicitudes"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-hospital-solicitudes', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-hospital-solicitudes"
                    onclick="tryItOut('GETapi-hospital-solicitudes');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-hospital-solicitudes"
                    onclick="cancelTryOut('GETapi-hospital-solicitudes');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-hospital-solicitudes"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/hospital/solicitudes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-hospital-solicitudes"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-hospital-solicitudes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-hospital-solicitudes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="hospitales-y-solicitudes-POSTapi-hospital-solicitudes">POST api/hospital/solicitudes</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-hospital-solicitudes">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/hospital/solicitudes" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/solicitudes"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-hospital-solicitudes">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-hospital-solicitudes" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-POSTapi-hospital-solicitudes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-hospital-solicitudes"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-hospital-solicitudes" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-hospital-solicitudes">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-POSTapi-hospital-solicitudes" data-method="POST"
      data-path="api/hospital/solicitudes"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-hospital-solicitudes', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-hospital-solicitudes"
                    onclick="tryItOut('POSTapi-hospital-solicitudes');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-hospital-solicitudes"
                    onclick="cancelTryOut('POSTapi-hospital-solicitudes');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-hospital-solicitudes"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/hospital/solicitudes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-hospital-solicitudes"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-hospital-solicitudes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-hospital-solicitudes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="hospitales-y-solicitudes-GETapi-hospital-solicitudes--solicitud-">GET api/hospital/solicitudes/{solicitud}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-hospital-solicitudes--solicitud-">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/hospital/solicitudes/564" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/solicitudes/564"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-hospital-solicitudes--solicitud-">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-hospital-solicitudes--solicitud-" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-hospital-solicitudes--solicitud-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-hospital-solicitudes--solicitud-"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-hospital-solicitudes--solicitud-" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-hospital-solicitudes--solicitud-">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-hospital-solicitudes--solicitud-" data-method="GET"
      data-path="api/hospital/solicitudes/{solicitud}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-hospital-solicitudes--solicitud-', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-hospital-solicitudes--solicitud-"
                    onclick="tryItOut('GETapi-hospital-solicitudes--solicitud-');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-hospital-solicitudes--solicitud-"
                    onclick="cancelTryOut('GETapi-hospital-solicitudes--solicitud-');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-hospital-solicitudes--solicitud-"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/hospital/solicitudes/{solicitud}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-hospital-solicitudes--solicitud-"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-hospital-solicitudes--solicitud-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-hospital-solicitudes--solicitud-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>solicitud</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="solicitud"                data-endpoint="GETapi-hospital-solicitudes--solicitud-"
               value="564"
               data-component="url">
    <br>
<p>Example: <code>564</code></p>
            </div>
                    </form>

                    <h2 id="hospitales-y-solicitudes-PUTapi-hospital-solicitudes--solicitud-">PUT api/hospital/solicitudes/{solicitud}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-hospital-solicitudes--solicitud-">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/hospital/solicitudes/564" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/solicitudes/564"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-hospital-solicitudes--solicitud-">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-hospital-solicitudes--solicitud-" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-PUTapi-hospital-solicitudes--solicitud-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-hospital-solicitudes--solicitud-"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-hospital-solicitudes--solicitud-" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-hospital-solicitudes--solicitud-">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-PUTapi-hospital-solicitudes--solicitud-" data-method="PUT"
      data-path="api/hospital/solicitudes/{solicitud}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-hospital-solicitudes--solicitud-', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-hospital-solicitudes--solicitud-"
                    onclick="tryItOut('PUTapi-hospital-solicitudes--solicitud-');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-hospital-solicitudes--solicitud-"
                    onclick="cancelTryOut('PUTapi-hospital-solicitudes--solicitud-');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-hospital-solicitudes--solicitud-"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/hospital/solicitudes/{solicitud}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/hospital/solicitudes/{solicitud}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-hospital-solicitudes--solicitud-"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-hospital-solicitudes--solicitud-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-hospital-solicitudes--solicitud-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>solicitud</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="solicitud"                data-endpoint="PUTapi-hospital-solicitudes--solicitud-"
               value="564"
               data-component="url">
    <br>
<p>Example: <code>564</code></p>
            </div>
                    </form>

                    <h2 id="hospitales-y-solicitudes-DELETEapi-hospital-solicitudes--solicitud-">DELETE api/hospital/solicitudes/{solicitud}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-hospital-solicitudes--solicitud-">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/hospital/solicitudes/564" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/solicitudes/564"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-hospital-solicitudes--solicitud-">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-hospital-solicitudes--solicitud-" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-DELETEapi-hospital-solicitudes--solicitud-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-hospital-solicitudes--solicitud-"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-hospital-solicitudes--solicitud-" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-hospital-solicitudes--solicitud-">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-DELETEapi-hospital-solicitudes--solicitud-" data-method="DELETE"
      data-path="api/hospital/solicitudes/{solicitud}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-hospital-solicitudes--solicitud-', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-hospital-solicitudes--solicitud-"
                    onclick="tryItOut('DELETEapi-hospital-solicitudes--solicitud-');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-hospital-solicitudes--solicitud-"
                    onclick="cancelTryOut('DELETEapi-hospital-solicitudes--solicitud-');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-hospital-solicitudes--solicitud-"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/hospital/solicitudes/{solicitud}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-hospital-solicitudes--solicitud-"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-hospital-solicitudes--solicitud-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-hospital-solicitudes--solicitud-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>solicitud</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="solicitud"                data-endpoint="DELETEapi-hospital-solicitudes--solicitud-"
               value="564"
               data-component="url">
    <br>
<p>Example: <code>564</code></p>
            </div>
                    </form>

                <h1 id="indicadores">Indicadores</h1>

    

                                <h2 id="indicadores-GETapi-hospital-indicadores">GET api/hospital/indicadores</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-hospital-indicadores">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/hospital/indicadores" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/hospital/indicadores"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-hospital-indicadores">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-hospital-indicadores" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-hospital-indicadores"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-hospital-indicadores"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-hospital-indicadores" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-hospital-indicadores">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-hospital-indicadores" data-method="GET"
      data-path="api/hospital/indicadores"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-hospital-indicadores', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-hospital-indicadores"
                    onclick="tryItOut('GETapi-hospital-indicadores');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-hospital-indicadores"
                    onclick="cancelTryOut('GETapi-hospital-indicadores');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-hospital-indicadores"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/hospital/indicadores</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-hospital-indicadores"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-hospital-indicadores"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-hospital-indicadores"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="indicadores-GETapi-admin-indicadores">GET api/admin/indicadores</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-admin-indicadores">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/admin/indicadores" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/indicadores"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-admin-indicadores">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-admin-indicadores" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-admin-indicadores"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-admin-indicadores"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-admin-indicadores" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-admin-indicadores">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-admin-indicadores" data-method="GET"
      data-path="api/admin/indicadores"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-admin-indicadores', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-admin-indicadores"
                    onclick="tryItOut('GETapi-admin-indicadores');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-admin-indicadores"
                    onclick="cancelTryOut('GETapi-admin-indicadores');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-admin-indicadores"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/admin/indicadores</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-admin-indicadores"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-admin-indicadores"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-admin-indicadores"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                <h1 id="notificaciones">Notificaciones</h1>

    

                                <h2 id="notificaciones-GETapi-notificaciones">GET /api/notificaciones
GET /api/notificaciones?leida=0   (solo las no leídas)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-notificaciones">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/notificaciones" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/notificaciones"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-notificaciones">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-notificaciones" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-notificaciones"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-notificaciones"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-notificaciones" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-notificaciones">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-notificaciones" data-method="GET"
      data-path="api/notificaciones"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-notificaciones', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-notificaciones"
                    onclick="tryItOut('GETapi-notificaciones');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-notificaciones"
                    onclick="cancelTryOut('GETapi-notificaciones');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-notificaciones"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/notificaciones</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-notificaciones"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-notificaciones"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-notificaciones"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="notificaciones-GETapi-notificaciones-no-leidas">GET /api/notificaciones/no-leidas
Devuelve solo el número, para el globito rojo de la campanita.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-notificaciones-no-leidas">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/notificaciones/no-leidas" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/notificaciones/no-leidas"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-notificaciones-no-leidas">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-notificaciones-no-leidas" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-notificaciones-no-leidas"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-notificaciones-no-leidas"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-notificaciones-no-leidas" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-notificaciones-no-leidas">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-notificaciones-no-leidas" data-method="GET"
      data-path="api/notificaciones/no-leidas"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-notificaciones-no-leidas', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-notificaciones-no-leidas"
                    onclick="tryItOut('GETapi-notificaciones-no-leidas');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-notificaciones-no-leidas"
                    onclick="cancelTryOut('GETapi-notificaciones-no-leidas');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-notificaciones-no-leidas"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/notificaciones/no-leidas</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-notificaciones-no-leidas"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-notificaciones-no-leidas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-notificaciones-no-leidas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="notificaciones-PATCHapi-notificaciones-leer-todas">PATCH /api/notificaciones/leer-todas</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PATCHapi-notificaciones-leer-todas">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://localhost:8000/api/notificaciones/leer-todas" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/notificaciones/leer-todas"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PATCH",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-notificaciones-leer-todas">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-notificaciones-leer-todas" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-PATCHapi-notificaciones-leer-todas"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-notificaciones-leer-todas"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-notificaciones-leer-todas" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-notificaciones-leer-todas">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-PATCHapi-notificaciones-leer-todas" data-method="PATCH"
      data-path="api/notificaciones/leer-todas"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-notificaciones-leer-todas', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-notificaciones-leer-todas"
                    onclick="tryItOut('PATCHapi-notificaciones-leer-todas');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-notificaciones-leer-todas"
                    onclick="cancelTryOut('PATCHapi-notificaciones-leer-todas');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-notificaciones-leer-todas"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/notificaciones/leer-todas</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-notificaciones-leer-todas"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-notificaciones-leer-todas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-notificaciones-leer-todas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="notificaciones-PATCHapi-notificaciones--notificacion_id--leer">PATCH /api/notificaciones/{notificacion}/leer</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PATCHapi-notificaciones--notificacion_id--leer">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://localhost:8000/api/notificaciones/1/leer" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/notificaciones/1/leer"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PATCH",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-notificaciones--notificacion_id--leer">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-notificaciones--notificacion_id--leer" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-PATCHapi-notificaciones--notificacion_id--leer"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-notificaciones--notificacion_id--leer"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-notificaciones--notificacion_id--leer" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-notificaciones--notificacion_id--leer">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-PATCHapi-notificaciones--notificacion_id--leer" data-method="PATCH"
      data-path="api/notificaciones/{notificacion_id}/leer"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-notificaciones--notificacion_id--leer', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-notificaciones--notificacion_id--leer"
                    onclick="tryItOut('PATCHapi-notificaciones--notificacion_id--leer');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-notificaciones--notificacion_id--leer"
                    onclick="cancelTryOut('PATCHapi-notificaciones--notificacion_id--leer');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-notificaciones--notificacion_id--leer"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/notificaciones/{notificacion_id}/leer</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-notificaciones--notificacion_id--leer"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-notificaciones--notificacion_id--leer"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-notificaciones--notificacion_id--leer"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Parámetros de la URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>notificacion_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="notificacion_id"                data-endpoint="PATCHapi-notificaciones--notificacion_id--leer"
               value="1"
               data-component="url">
    <br>
<p>The ID of the notificacion. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="notificaciones-GETapi-notificaciones-push-clave">GET /api/notificaciones/push/clave
Clave pública (VAPID) que el navegador necesita para suscribirse.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-notificaciones-push-clave">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/notificaciones/push/clave" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/notificaciones/push/clave"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-notificaciones-push-clave">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-notificaciones-push-clave" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-GETapi-notificaciones-push-clave"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-notificaciones-push-clave"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-notificaciones-push-clave" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-GETapi-notificaciones-push-clave">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-GETapi-notificaciones-push-clave" data-method="GET"
      data-path="api/notificaciones/push/clave"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-notificaciones-push-clave', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-notificaciones-push-clave"
                    onclick="tryItOut('GETapi-notificaciones-push-clave');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-notificaciones-push-clave"
                    onclick="cancelTryOut('GETapi-notificaciones-push-clave');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-notificaciones-push-clave"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/notificaciones/push/clave</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-notificaciones-push-clave"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-notificaciones-push-clave"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-notificaciones-push-clave"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="notificaciones-POSTapi-notificaciones-push-suscripcion">POST /api/notificaciones/push/suscripcion
Guarda (o actualiza) la suscripción de este dispositivo para el usuario conectado.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-notificaciones-push-suscripcion">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/notificaciones/push/suscripcion" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"endpoint\": \"b\",
    \"keys\": {
        \"p256dh\": \"n\",
        \"auth\": \"g\"
    }
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/notificaciones/push/suscripcion"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "endpoint": "b",
    "keys": {
        "p256dh": "n",
        "auth": "g"
    }
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-notificaciones-push-suscripcion">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-notificaciones-push-suscripcion" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-POSTapi-notificaciones-push-suscripcion"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-notificaciones-push-suscripcion"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-notificaciones-push-suscripcion" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-notificaciones-push-suscripcion">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-POSTapi-notificaciones-push-suscripcion" data-method="POST"
      data-path="api/notificaciones/push/suscripcion"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-notificaciones-push-suscripcion', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-notificaciones-push-suscripcion"
                    onclick="tryItOut('POSTapi-notificaciones-push-suscripcion');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-notificaciones-push-suscripcion"
                    onclick="cancelTryOut('POSTapi-notificaciones-push-suscripcion');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-notificaciones-push-suscripcion"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/notificaciones/push/suscripcion</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-notificaciones-push-suscripcion"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-notificaciones-push-suscripcion"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-notificaciones-push-suscripcion"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>endpoint</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="endpoint"                data-endpoint="POSTapi-notificaciones-push-suscripcion"
               value="b"
               data-component="body">
    <br>
<p>Must be a valid URL. Must start with one of <code>https://</code> validation.max. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>keys</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>

            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>p256dh</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="keys.p256dh"                data-endpoint="POSTapi-notificaciones-push-suscripcion"
               value="n"
               data-component="body">
    <br>
<p>validation.max. Example: <code>n</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>auth</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="keys.auth"                data-endpoint="POSTapi-notificaciones-push-suscripcion"
               value="g"
               data-component="body">
    <br>
<p>validation.max. Example: <code>g</code></p>
                    </div>
                                    </details>
        </div>
        </form>

                    <h2 id="notificaciones-DELETEapi-notificaciones-push-suscripcion">DELETE /api/notificaciones/push/suscripcion
Deja de enviar avisos a este dispositivo (por ejemplo al cerrar sesión).</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-notificaciones-push-suscripcion">
<blockquote>Ejemplo de petición:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/notificaciones/push/suscripcion" \
    --header "Authorization: Bearer {TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"endpoint\": \"b\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/notificaciones/push/suscripcion"
);

const headers = {
    "Authorization": "Bearer {TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "endpoint": "b"
};

fetch(url, {
    method: "DELETE",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-notificaciones-push-suscripcion">
            <blockquote>
            <p>Ejemplo de respuesta (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-notificaciones-push-suscripcion" hidden>
    <blockquote>Respuesta recibida<span
                id="execution-response-status-DELETEapi-notificaciones-push-suscripcion"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-notificaciones-push-suscripcion"
      data-empty-response-text="<Respuesta vacía>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-notificaciones-push-suscripcion" hidden>
    <blockquote>La petición falló con el error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-notificaciones-push-suscripcion">

Revisa que la API esté encendida (php artisan serve) y que tengas conexión.</code></pre>
</span>
<form id="form-DELETEapi-notificaciones-push-suscripcion" data-method="DELETE"
      data-path="api/notificaciones/push/suscripcion"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-notificaciones-push-suscripcion', this);">
    <h3>
        Petición&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-notificaciones-push-suscripcion"
                    onclick="tryItOut('DELETEapi-notificaciones-push-suscripcion');">Probar ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-notificaciones-push-suscripcion"
                    onclick="cancelTryOut('DELETEapi-notificaciones-push-suscripcion');" hidden>Cancelar 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-notificaciones-push-suscripcion"
                    data-initial-text="Enviar petición 💥"
                    data-loading-text="⏱ Enviando..."
                    hidden>Enviar petición 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/notificaciones/push/suscripcion</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Cabeceras</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-notificaciones-push-suscripcion"
               value="Bearer {TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-notificaciones-push-suscripcion"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-notificaciones-push-suscripcion"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Parámetros del cuerpo</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>endpoint</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="endpoint"                data-endpoint="DELETEapi-notificaciones-push-suscripcion"
               value="b"
               data-component="body">
    <br>
<p>validation.max. Example: <code>b</code></p>
        </div>
        </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
