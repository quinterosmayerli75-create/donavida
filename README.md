# 🩸 DonaVida – Red de donantes de sangre

Plataforma web que conecta a los hospitales de Cochabamba con donantes voluntarios de sangre, filtrando por compatibilidad sanguínea, cercanía y disponibilidad médica del donante.

Flujo principal: **solicitud → notificación → cita → donación registrada**.

## Estructura del repositorio

```
donavida/
├── backend/            # API REST – Laravel 13 + Sanctum + MySQL
├── frontend/           # SPA – React + TypeScript + Vite + Tailwind
├── database/
│   └── donavida.sql    # Script SQL equivalente a las migraciones (documentación y diagrama ER)
├── TAREAS.md           # División del trabajo y forma de trabajar con Git
└── README.md
```

## Requisitos

- PHP 8.3 o superior y [Composer](https://getcomposer.org/)
- MySQL 8 o XAMPP (MariaDB)
- Node.js 22 o superior
- Git

## Instalación (cada integrante, la primera vez)

### 1. Clonar

```bash
git clone https://github.com/USUARIO/donavida.git
cd donavida
git checkout develop
```

### 2. Base de datos

Crear una base vacía llamada `donavida` (en phpMyAdmin o con `CREATE DATABASE donavida;`).

### 3. Backend

```bash
cd backend
composer install
cp .env.example .env          # en Windows: copy .env.example .env
php artisan key:generate
```

Revisar en `.env` el usuario y contraseña de MySQL (`DB_USERNAME`, `DB_PASSWORD`). Después:

```bash
php artisan migrate:fresh --seed   # crea las tablas y carga los datos de prueba
php artisan storage:link           # una sola vez: permite ver las fotos que suben los donantes
php artisan serve                  # API en http://localhost:8000
```

Probar en el navegador: http://localhost:8000/api/estado y http://localhost:8000/api/tipos-sangre

### 4. Frontend (en otra terminal)

```bash
cd frontend
npm install
cp .env.example .env          # en Windows: copy .env.example .env
npm run dev                   # http://localhost:5173
```

Si la página muestra los 8 tipos de sangre, frontend y backend están conectados ✅

### 5. Avisos push y correos (en otra terminal)

Los avisos que salen arriba de la pantalla (como WhatsApp, con sonido, aunque DonaVida esté cerrada) y los correos los envía la cola. Una sola vez, crea las claves de los avisos y cópialas al `.env` del backend:

```powershell
cd backend
$env:OPENSSL_CONF="C:\php84\extras\ssl\openssl.cnf"   # solo Windows: la carpeta extras\ssl de tu PHP
php artisan donavida:claves-push                      # copia VAPID_PUBLIC_KEY y VAPID_PRIVATE_KEY al .env
php artisan queue:work --tries=3                      # deja esta terminal abierta
```

Luego entra como donante en **Chrome o Edge**, toca **Activar avisos** y acepta el permiso. Cuando un hospital publique una solicitud compatible, el aviso llega aunque la pestaña esté cerrada.

- En el **celular** los avisos necesitan que la app esté publicada con **HTTPS** (en `localhost` solo funcionan en la misma computadora).
- En **iPhone** primero hay que agregar DonaVida a la pantalla de inicio (Compartir → *Agregar a inicio*), iOS 16.4 o superior.

### 6. Avisos automáticos (en otra terminal)

El recordatorio 2 horas antes de cada cita y el aviso "¡Ya puedes donar otra vez!" los manda el programador de tareas:

```bash
cd backend
php artisan schedule:work          # deja esta terminal abierta
```

Para probarlos al momento sin esperar: `php artisan donavida:recordar-citas` y `php artisan donavida:avisar-puede-donar`.

### 7. Probar en el celular (túnel HTTPS, gratis)

Los avisos push solo funcionan en direcciones `https://`. Para probarlos en el celular sin publicar la app, se usa un túnel de Cloudflare que da una dirección temporal a tu computadora:

```powershell
winget install --id Cloudflare.cloudflared -e   # una sola vez
cd frontend
$env:VITE_API_URL="/api"                        # la página y la API salen por la misma dirección
npm run dev
```

En otra terminal:

```powershell
cloudflared tunnel --url http://localhost:5173
```

Copia la dirección `https://....trycloudflare.com` que aparece y ábrela en el celular. Funciona solo mientras la computadora esté prendida con el backend, la cola y `npm run dev`; cada vez que lo enciendes la dirección cambia.

## Documentación de la API

Con el backend encendido: **http://localhost:8000/docs** (agrupada por módulo, con botón "Probar"). Si cambias rutas, vuelve a generarla con `php artisan scribe:generate`.

## Correo real

Mientras `MAIL_MAILER=log`, los correos solo se guardan en `backend/storage/logs/laravel.log`. Para enviarlos de verdad, cambia en `backend/.env`:

```dotenv
# Opción A: Mailtrap (correos de prueba que se ven en mailtrap.io, no llegan a nadie)
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=<usuario de Mailtrap>
MAIL_PASSWORD=<contraseña de Mailtrap>

# Opción B: Gmail (llegan de verdad). Usa una "contraseña de aplicación", no tu contraseña normal
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=<tu correo de Gmail>
MAIL_PASSWORD=<contraseña de aplicación de 16 letras>

MAIL_FROM_ADDRESS="<el mismo correo>"
MAIL_FROM_NAME="DonaVida"
```

Después reinicia `php artisan queue:work`.

**Opción C: Brevo (en el hosting).** Railway gratis bloquea SMTP, así que ahí los correos salen por la API de Brevo (HTTPS, 300 correos al día gratis):

1. Crea la cuenta en brevo.com (plan gratis) y verifica tu teléfono.
2. *Configuración → Remitentes*: verifica el correo que enviará.
3. *Configuración → SMTP y API → Claves API*: crea una clave **restringida** con *Emails transaccionales: Todos*.

```dotenv
MAIL_MAILER=brevo_o_log           # si Brevo falla, el correo queda en el log y la página no se rompe
BREVO_API_KEY=<la clave de Brevo>
MAIL_FROM_ADDRESS=correo@verificado.com   # sin < > ni comillas
MAIL_FROM_NAME=DonaVida
```

## Publicar en internet (checklist)

Para que los avisos lleguen a los celulares la app debe estar en una dirección **HTTPS**:

- [ ] Backend (Laravel + MySQL) en el servidor, con `APP_ENV=production`, `APP_DEBUG=false` y `APP_URL` con la dirección real.
- [ ] `FRONTEND_URL` con la dirección de la página (se usa en el enlace de "Olvidé mi contraseña").
- [ ] Claves `VAPID_*` nuevas para ese servidor (`php artisan donavida:claves-push`).
- [ ] `php artisan queue:work` funcionando siempre (supervisor o el panel del hosting).
- [ ] Tarea cron cada minuto: `php artisan schedule:run`.
- [ ] Frontend: `VITE_API_URL=https://<api>/api` y `npm run build`; subir la carpeta `frontend/dist`.
- [ ] Que el servidor del frontend devuelva `index.html` en todas las rutas (por ejemplo `/donante/solicitudes`).

### En Railway gratis (solo 3 servicios: MySQL, backend y frontend)

La prueba gratis no deja crear los servicios "cola" y "tareas". Sin ellos todo funciona igual con estas variables en el backend:

| Variable | Valor | Para qué |
|---|---|---|
| `QUEUE_CONNECTION` | `sync` | Los avisos push y los correos se envían al momento, sin `queue:work` |
| `TAREAS_EN_PETICIONES` | `true` | Los recordatorios se revisan al usar la API (sin `schedule:work`) |
| `TAREAS_CADA_SEGUNDOS` | `20` (demo) o `300` | Cada cuánto, como mucho, se revisan las citas próximas |
| `MAIL_MAILER` | `brevo_o_log` | Correos reales con Brevo (ver "Correo real", opción C) |

- Backend: *Root Directory* `/backend`, *Pre-Deploy Command* `sh ./railway/init-app.sh`, dominio en el puerto `8080`.
- Frontend: *Root Directory* `/frontend` (usa su `Dockerfile`), variable `VITE_API_URL`, dominio en el puerto `3000`.
- Opcional: un *volume* en el backend montado en `/app/storage/app` para que las fotos no se borren al volver a desplegar.
- Opcional: [cron-job.org](https://cron-job.org) visitando `https://<api>/api/tipos-sangre` cada 5 minutos, para que los recordatorios salgan aunque nadie use la página.

## Probar el módulo de hospitales en Thunder Client

1. Con la API iniciada y los seeders cargados, importa la [colección del módulo 3](docs/postman/DonaVida-Modulo3-Hospitales.postman_collection.json) desde **Collections → Import**. Si las variables no aparecen, agrégalas a un entorno activo. Usa `base_url=http://127.0.0.1:8000/api`.
2. Ejecuta **Consultar catálogo de tipos de sangre** y guarda el ID de `A+` en `tipo_sangre_id`. Inicia sesión como Hospital Central y copia el campo `token` en `token_hospital`.
3. Ejecuta **Ver perfil** y **Listar solicitudes del hospital**. Completa `fecha_limite` con una fecha futura en formato ISO 8601 con `-04:00` para Bolivia. Publica la solicitud y guarda `solicitud.id` en `solicitud_id`.
4. Ejecuta **Buscar donantes compatibles por distancia**. Con los datos de prueba originales aparecen `O-` y `A+` en ese orden. Los donantes elegibles sin coordenadas quedan al final con `distancia_km: null`.
5. Edita la solicitud y cancélala al final. Usa **Ver solicitud** para confirmar que el registro conserva el estado `cancelada`.

Al publicar, la API devuelve `notificaciones_creadas` con el número de avisos guardados. Cada donante elegible, incluso si todavía no indicó su ubicación, puede ver su aviso como no leído en `GET /api/notificaciones` con su propia cuenta.

## Probar el módulo de citas y donaciones en Postman

El backend de Mollo incluye citas, asistencia, donaciones, campañas con cupos e indicadores. Consulta [las rutas y el flujo del módulo 4](docs/MODULO4.md) e importa [su colección de Postman](docs/postman/DonaVida-Modulo4-Citas-Donaciones.postman_collection.json). Para procesar los correos de confirmación, ejecuta `php artisan queue:work --tries=3` desde `backend` en otra terminal.

Las pruebas automáticas se ejecutan desde `backend` con `php artisan test`; usan SQLite en memoria. Las fechas de la API son UTC y el frontend debe mostrarlas en hora de Bolivia (`America/La_Paz`, UTC−04:00).

## Cuentas de prueba

Todas usan la contraseña `password123`.

| Rol | Correo | Para probar |
|---|---|---|
| Administrador | admin@donavida.test | Validar hospitales |
| Hospital | central@donavida.test | Hospital verificado con 1 solicitud y 1 campaña |
| Hospital | norte@donavida.test | Hospital **sin verificar** |
| Donante O- | ana@donavida.test | Nunca donó: puede donar |
| Donante O+ | luis@donavida.test | Donó hace 1 mes: **no** puede donar |
| Donante A+ | sofia@donavida.test | Donó hace 4 meses: puede donar |
| Donante AB+ | diego@donavida.test | Receptor universal |

## Modelo de datos (10 tablas)

`roles`, `usuarios`, `tipos_sangre`, `donantes`, `hospitales`, `solicitudes`, `campanas`, `citas`, `donaciones`, `notificaciones`.

Laravel crea además tablas internas (`sessions`, `cache`, `jobs`, `personal_access_tokens`, `password_reset_tokens`). Son del framework y no forman parte del modelo del negocio.

Reglas de negocio importantes:

- Un donante solo puede agendar una cita si pasaron **3 meses** desde su última donación (`Donante::puedeDonarHoy()`).
- Solo pueden donar personas de **18 a 60 años** (Ley 1687, art. 19).
- Una cita pertenece a una solicitud **o** a una campaña, nunca a las dos (restricción `CHECK` en la base de datos).
- Nada se borra: los registros cambian de `estado`.
