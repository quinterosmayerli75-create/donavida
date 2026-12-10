<?php

use App\Http\Controllers\Api\AdministradorController;
use App\Http\Controllers\Api\AdministradorHospitalController;
use App\Http\Controllers\Api\AutenticacionController;
use App\Http\Controllers\Api\CampanaController;
use App\Http\Controllers\Api\CitaController;
use App\Http\Controllers\Api\DonacionController;
use App\Http\Controllers\Api\DonanteController;
use App\Http\Controllers\Api\HospitalController;
use App\Http\Controllers\Api\IndicadorController;
use App\Http\Controllers\Api\MapaRedController;
use App\Http\Controllers\Api\NotificacionController;
use App\Http\Controllers\Api\OportunidadDonacionController;
use App\Http\Controllers\Api\RecuperacionContrasenaController;
use App\Http\Controllers\Api\SolicitudController;
use App\Http\Controllers\Api\SuscripcionPushController;
use App\Http\Middleware\VerificarHospitalActivo;
use App\Models\Rol;
use App\Models\TipoSangre;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| API de DonaVida  (todas las rutas empiezan con /api)
|--------------------------------------------------------------------------
| Cada integrante agrega aquí las rutas de su módulo, dentro de su bloque.
| Ver TAREAS.md en la raíz del repositorio.
|
| Para proteger por rol:  ->middleware('rol:hospital')
| Roles: administrador, hospital, donante
*/

// Prueba rápida de que la API responde: GET /api/estado
Route::get('/estado', function () {
    return response()->json([
        'sistema' => 'DonaVida API',
        'estado' => 'funcionando',
    ]);
});

// Catálogo público de tipos de sangre: GET /api/tipos-sangre
Route::get('/tipos-sangre', function () {
    return TipoSangre::orderBy('id')->get();
});

// Módulo 2 (Maya): foto de perfil del donante. Se entrega desde Laravel para no depender del
// acceso directo public/storage (php artisan storage:link), que el hosting no crea.
// Solo nombres generados por Laravel (letras y números + extensión de imagen): nada de "../"
Route::get('/fotos/{archivo}', function (string $archivo) {
    abort_unless(Storage::disk('public')->exists('fotos/'.$archivo), 404);

    return Storage::disk('public')->response('fotos/'.$archivo, null, [
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where('archivo', '[A-Za-z0-9]+\.(jpg|jpeg|png|webp)')->name('fotos.ver');

// ---------- Módulo 1: Autenticación y usuarios (Mayerli) — rutas públicas ----------
Route::post('/registro/donante', [AutenticacionController::class, 'registrarDonante']);
Route::post('/registro/hospital', [AutenticacionController::class, 'registrarHospital']);
Route::post('/login', [AutenticacionController::class, 'iniciarSesion']);
// "Olvidé mi contraseña": máximo 5 intentos por minuto para frenar abusos
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/contrasena/olvide', [RecuperacionContrasenaController::class, 'enviarEnlace']);
    Route::post('/contrasena/restablecer', [RecuperacionContrasenaController::class, 'restablecer']);
});

// ---------- Rutas que necesitan token (Authorization: Bearer <token>) ----------
Route::middleware('auth:sanctum')->group(function () {

    // ---------- Módulo 1: Autenticación, usuarios y notificaciones (Mayerli) ----------
    Route::get('/yo', [AutenticacionController::class, 'usuarioActual']);
    Route::post('/logout', [AutenticacionController::class, 'cerrarSesion']);

    Route::get('/notificaciones', [NotificacionController::class, 'listar']);
    Route::get('/notificaciones/no-leidas', [NotificacionController::class, 'contarNoLeidas']);
    Route::patch('/notificaciones/leer-todas', [NotificacionController::class, 'marcarTodasLeidas']);
    Route::patch('/notificaciones/{notificacion}/leer', [NotificacionController::class, 'marcarLeida']);
    Route::get('/notificaciones/push/clave', [SuscripcionPushController::class, 'clavePublica']);
    Route::post('/notificaciones/push/suscripcion', [SuscripcionPushController::class, 'guardar']);
    Route::delete('/notificaciones/push/suscripcion', [SuscripcionPushController::class, 'eliminar']);

    Route::middleware('rol:'.Rol::ADMINISTRADOR)->prefix('admin')->group(function () {
        Route::get('/hospitales', [AdministradorHospitalController::class, 'listar']);
        Route::patch('/hospitales/{hospital}/validar', [AdministradorHospitalController::class, 'validar']);
        Route::patch('/hospitales/{hospital}/desactivar', [AdministradorHospitalController::class, 'desactivar']);
        Route::get('/usuarios', [AdministradorController::class, 'usuarios']);
        Route::patch('/usuarios/{usuario}/estado', [AdministradorController::class, 'cambiarEstado']);
        Route::get('/campanas', [AdministradorController::class, 'campanas']);
        Route::get('/mapa', MapaRedController::class);
        Route::post('/hospitales', [AdministradorController::class, 'crearHospital']);
        Route::put('/hospitales/{hospital}', [AdministradorController::class, 'actualizarHospital']);
        Route::post('/donantes', [AdministradorController::class, 'crearDonante']);
        Route::get('/donantes/{donante}', [AdministradorController::class, 'verDonante']);
        Route::put('/donantes/{donante}', [AdministradorController::class, 'actualizarDonante']);
    });

    // ---------- Módulo 2: Donantes (Maya) ----------
    Route::middleware('rol:'.Rol::DONANTE)->prefix('donante')->group(function () {
        Route::get('/perfil', [DonanteController::class, 'verPerfil']);
        Route::put('/perfil', [DonanteController::class, 'actualizarPerfil']);
        Route::get('/puedo-donar', [DonanteController::class, 'puedoDonar']);
        Route::get('/historial', [DonanteController::class, 'historial']);
        Route::get('/puntos-cercanos', [DonanteController::class, 'puntosCercanos']);
        Route::get('/donaciones/{donacion}/certificado', [DonanteController::class, 'certificado'])->whereNumber('donacion');
    });

    // ---------- Módulo 3: Hospitales y solicitudes (Mati) ----------
    Route::middleware(['rol:'.Rol::HOSPITAL, VerificarHospitalActivo::class])
        ->prefix('hospital')
        ->name('hospital.')
        ->where(['solicitud' => '[0-9]+'])
        ->group(function () {
            Route::get('/perfil', [HospitalController::class, 'show']);
            Route::put('/perfil', [HospitalController::class, 'update']);
            Route::get('/solicitudes/{solicitud}/donantes-compatibles', [SolicitudController::class, 'donantesCompatibles'])
                ->name('solicitudes.donantes-compatibles');
            Route::apiResource('solicitudes', SolicitudController::class)
                ->parameters(['solicitudes' => 'solicitud']);
        });

    // ---------- Módulo 4: Citas, donaciones y campañas (Mollo) ----------
    Route::middleware('rol:'.Rol::DONANTE)->prefix('donante')->group(function () {
        Route::get('/solicitudes', [OportunidadDonacionController::class, 'solicitudes']);
        Route::get('/campanas', [OportunidadDonacionController::class, 'campanas']);
        Route::get('/citas', [CitaController::class, 'misCitas']);
        Route::post('/citas', [CitaController::class, 'store']);
        Route::patch('/citas/{cita}/cancelar', [CitaController::class, 'cancelarDonante'])->whereNumber('cita');
    });

    Route::middleware(['rol:'.Rol::HOSPITAL, VerificarHospitalActivo::class])
        ->prefix('hospital')->group(function () {
            Route::get('/citas', [CitaController::class, 'agenda']);
            Route::patch('/citas/{cita}/asistencia', [CitaController::class, 'asistencia'])->whereNumber('cita');
            Route::patch('/citas/{cita}/cancelar', [CitaController::class, 'cancelarHospital'])->whereNumber('cita');
            Route::post('/citas/{cita}/donacion', [DonacionController::class, 'store'])->whereNumber('cita');
            Route::get('/donaciones', [DonacionController::class, 'index']);
            Route::apiResource('campanas', CampanaController::class)->parameters(['campanas' => 'campana'])->whereNumber('campana');
            Route::get('/indicadores', [IndicadorController::class, 'hospital']);
        });

    Route::get('/admin/indicadores', [IndicadorController::class, 'administrador'])
        ->middleware('rol:'.Rol::ADMINISTRADOR);
});
