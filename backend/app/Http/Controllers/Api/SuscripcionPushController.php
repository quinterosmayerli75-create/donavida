<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SuscripcionPush;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Módulo 1 (Mayerli): activar y desactivar los avisos push de un dispositivo.
 * El navegador pide permiso, crea la suscripción y la manda aquí para guardarla.
 *
 * @group Notificaciones
 */
class SuscripcionPushController extends Controller
{
    /**
     * GET /api/notificaciones/push/clave
     * Clave pública (VAPID) que el navegador necesita para suscribirse.
     */
    public function clavePublica(): JsonResponse
    {
        return response()->json(['clave_publica' => config('services.webpush.public_key')]);
    }

    /**
     * POST /api/notificaciones/push/suscripcion
     * Guarda (o actualiza) la suscripción de este dispositivo para el usuario conectado.
     */
    public function guardar(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'endpoint' => ['required', 'url', 'starts_with:https://', 'max:2000'],
            'keys.p256dh' => ['required', 'string', 'max:255'],
            'keys.auth' => ['required', 'string', 'max:255'],
        ]);

        // Si el dispositivo ya estaba guardado (incluso con otra cuenta), pasa a ser del usuario actual
        SuscripcionPush::updateOrCreate(
            ['endpoint_hash' => SuscripcionPush::huella($datos['endpoint'])],
            [
                'usuario_id' => $request->user()->id,
                'endpoint' => $datos['endpoint'],
                'clave_p256dh' => $datos['keys']['p256dh'],
                'clave_auth' => $datos['keys']['auth'],
            ],
        );

        return response()->json(['mensaje' => 'Avisos activados en este dispositivo.'], 201);
    }

    /**
     * DELETE /api/notificaciones/push/suscripcion
     * Deja de enviar avisos a este dispositivo (por ejemplo al cerrar sesión).
     */
    public function eliminar(Request $request): JsonResponse
    {
        $datos = $request->validate(['endpoint' => ['required', 'string', 'max:2000']]);

        SuscripcionPush::where('usuario_id', $request->user()->id)
            ->where('endpoint_hash', SuscripcionPush::huella($datos['endpoint']))
            ->delete();

        return response()->json(['mensaje' => 'Avisos desactivados en este dispositivo.']);
    }
}
