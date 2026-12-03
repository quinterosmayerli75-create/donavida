# División del trabajo – DonaVida

Los 4 integrantes trabajan en **backend y frontend**. Cada uno es dueño de un módulo completo: hace su API en Laravel y luego las pantallas en React que la consumen.

## Integrantes y módulos

### 👤 Mayerli — Autenticación, usuarios y notificaciones
**Tablas:** `usuarios`, `roles`, `notificaciones`

Backend:
- [x] `POST /api/registro`: registro de donante (crea usuario + donante) y de hospital (crea usuario + hospital con `verificado = false`)
- [x] `POST /api/login` y `POST /api/logout` con Laravel Sanctum (tokens)
- [x] Middleware de roles (`administrador`, `hospital`, `donante`)
- [x] Recuperación de contraseña por correo (enlace de 60 minutos, un solo uso)
- [x] Administrador: listar y validar hospitales
- [x] Notificaciones: listar, marcar como leída, contador de no leídas
- [x] Tiempo real: **avisos push** (Web Push) que llegan aunque la app esté cerrada, en lugar de Laravel Reverb

Frontend:
- [x] Login y registro
- [x] Guardar el token y rutas protegidas por rol
- [x] Layout general con menú según el rol
- [x] Campanita de notificaciones con avisos push y sonido

### 👤 Maya — Donantes
**Tablas:** `donantes`, `tipos_sangre`

Backend:
- [x] Ver y editar el perfil del donante (tipo de sangre, ubicación, disponibilidad)
- [x] Validar edad de 18 a 60 años al registrar
- [x] Historial de donaciones del donante
- [x] Endpoint "¿puedo donar?" usando `Donante::puedeDonarHoy()` (regla de los 3 meses)
- [x] Pruebas automáticas de la regla de los 3 meses

Frontend:
- [x] Portal del donante: perfil, mapa (Leaflet) para marcar su ubicación
- [x] Historial de donaciones e insignias ("Héroe nivel X")

### 👤 Mati — Hospitales, solicitudes y emparejamiento
**Tablas:** `hospitales`, `solicitudes`

Backend:
- [x] Perfil del hospital (editar datos, ubicación, WhatsApp)
- [x] CRUD de solicitudes urgentes (cancelar = cambiar `estado`, no borrar)
- [x] **Emparejamiento:** buscar donantes con tipo compatible (`puede_recibir_de`), disponibles, que puedan donar hoy, ordenados por distancia (fórmula de Haversine)
- [x] Al publicar una solicitud, crear una notificación para cada donante compatible (usa el modelo de A)

Frontend:
- [x] Panel del hospital: listado y formulario de solicitudes
- [x] Mapa con el hospital y los donantes compatibles cercanos
- [x] Botón "Abrir WhatsApp" del hospital (link `wa.me`)

### 👤 Mollo — Citas, donaciones, campañas y reportes
**Tablas:** `citas`, `donaciones`, `campanas`

Backend:
- [x] Donante acepta una solicitud o campaña y elige horario: crea la cita **solo si** `puedeDonarHoy()` es verdadero
- [x] Hospital confirma asistencia (`asistio` / `no_asistio`)
- [x] Registrar donación: crea la donación, actualiza `fecha_ultima_donacion` del donante y `unidades_confirmadas` de la solicitud
- [x] CRUD de campañas con control de cupos
- [x] Indicadores para el panel (donaciones por tipo de sangre, solicitudes por estado)
- [x] Correo de confirmación de cita en cola (configuración Mailtrap documentada; entrega SMTP pendiente de credenciales)

API, colección Postman y pruebas: [guía del módulo 4](docs/MODULO4.md). No requiere nuevas migraciones.

Frontend:
- [x] Donante: ver solicitudes/campañas, aceptar y elegir horario, ver mis citas
- [x] Hospital: agenda de citas, marcar asistencia, registrar donación
- [x] Campañas y dashboard con indicadores

### Tareas compartidas (al final)
- [x] Documentación de la API con Scribe (http://localhost:8000/docs) y colección de Postman
- [ ] Pruebas generales y corrección de errores
- [ ] Correo real (Mailtrap o Gmail): falta poner las credenciales en el `.env`
- [ ] Publicar la app con HTTPS (necesario para los avisos en el celular)
- [ ] Instalar DonaVida como app en el celular (PWA)
- [ ] Unir `develop` a `main` para la entrega
- [ ] Preparar la defensa

### Extras agregados (Mayerli)
- [x] Avisos push con sonido para solicitudes urgentes
- [x] Recordatorio automático 2 horas antes de la cita
- [x] Aviso automático "¡Ya puedes donar otra vez!" al cumplir los 3 meses
- [x] Contador de impacto real del donante (cada donación ayuda hasta a 3 personas)
- [x] Compartir una urgencia por WhatsApp
- [x] Mapa de la red para el administrador: dónde conviene hacer una campaña
- [x] El donante no puede cambiar su grupo sanguíneo (solo el administrador)

## Orden de trabajo

| Fase | Qué se hace | Quién |
|---|---|---|
| 0 | Repositorio, base de datos (migraciones, modelos, seeders) y estructura del frontend | ✅ Listo |
| 1 | Backend de cada módulo + pruebas en Postman | Los 4, en paralelo |
| 2 | Frontend de cada módulo | Los 4, en paralelo |
| 3 | Integración: tiempo real, correos, documentación, pruebas | Los 4 |

**Mientras A termina el login**, los demás pueden probar sus rutas protegidas creando un token con los usuarios de prueba:

```bash
php artisan tinker
>>> App\Models\Usuario::where('email', 'central@donavida.test')->first()->createToken('pruebas')->plainTextToken
```

Ese token se usa en Postman como `Authorization: Bearer <token>`.

## Cómo trabajamos con Git

### Ramas

- `main` → versión estable, solo para entregas y presentaciones.
- `develop` → donde se junta el trabajo de todos.
- `feature/<modulo>-<tarea>` → una rama por tarea. Ejemplos: `feature/auth-login`, `feature/donantes-perfil`, `feature/solicitudes-emparejamiento`, `feature/citas-registrar-donacion`.

### Flujo de cada tarea

```bash
git checkout develop
git pull origin develop                      # traer lo último
git checkout -b feature/donantes-perfil      # crear tu rama

# ... programar ...

git add .
git commit -m "feat(donantes): editar perfil del donante"
git push -u origin feature/donantes-perfil
```

Después, en GitHub: **Pull Request de tu rama hacia `develop`**. Otro integrante lo revisa y lo aprueba.

### Mensajes de commit

- `feat(modulo): ...` → algo nuevo
- `fix(modulo): ...` → corrección de un error
- `docs: ...` → documentación
- `refactor(modulo): ...` → mejorar código sin cambiar lo que hace

### Reglas

1. Nunca subir el archivo `.env`.
2. Nadie programa directo en `main` ni en `develop`.
3. Para cambiar la base de datos se crea una **nueva migración** (`php artisan make:migration ...`), se avisa al grupo y se actualiza `database/donavida.sql`.
4. Si alguien cambió la base, los demás ejecutan `php artisan migrate:fresh --seed` después de hacer `pull`.
5. Hacer `pull` de `develop` seguido para evitar conflictos grandes.
