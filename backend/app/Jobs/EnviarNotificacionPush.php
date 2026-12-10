<?php

namespace App\Jobs;

use App\Models\Notificacion;
use Composer\CaBundle\CaBundle;
use GuzzleHttp\Client as ClienteHttp;
use App\Models\SuscripcionPush;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

/**
 * Módulo 1 (Mayerli): manda una notificación de la campanita como aviso push
 * a todos los dispositivos donde el usuario activó los avisos.
 * Corre en la cola para que publicar una solicitud no tarde aunque haya muchos donantes.
 */
class EnviarNotificacionPush implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public readonly int $notificacionId)
    {
        // Si la notificación se crea dentro de una transacción, se espera a que se confirme
        $this->afterCommit();
    }

    public function handle(): void
    {
        $notificacion = Notificacion::find($this->notificacionId);
        $clavePublica = config('services.webpush.public_key');
        $clavePrivada = config('services.webpush.private_key');

        // Sin claves VAPID configuradas no se puede enviar nada (por ejemplo en los tests)
        if ($notificacion === null || empty($clavePublica) || empty($clavePrivada)) {
            return;
        }

        $suscripciones = SuscripcionPush::where('usuario_id', $notificacion->usuario_id)->get();
        if ($suscripciones->isEmpty()) {
            return;
        }

        $webPush = new WebPush([
            'VAPID' => [
                'subject' => config('services.webpush.subject'),
                'publicKey' => $clavePublica,
                'privateKey' => $clavePrivada,
            ],
        ], [
            // 'high' hace que el celular muestre el aviso al momento aunque esté en ahorro de batería
            'urgency' => $notificacion->tipo === 'solicitud_urgente' ? 'high' : 'normal',
            'TTL' => 60 * 60 * 24,
        ], new ClienteHttp([
            // Certificados para la conexión HTTPS con Google y Microsoft. Muchos PHP de Windows
            // (XAMPP, instalación manual) no traen esta lista y el envío fallaría con "cURL error 60".
            'verify' => CaBundle::getSystemCaRootBundlePath(),
            'timeout' => 30,
        ]));

        $contenido = json_encode([
            'id' => $notificacion->id,
            'tipo' => $notificacion->tipo,
            'titulo' => $notificacion->titulo,
            'mensaje' => $notificacion->mensaje,
            'url' => $this->pantallaDelAviso($notificacion),
        ], JSON_UNESCAPED_UNICODE);

        foreach ($suscripciones as $suscripcion) {
            $webPush->queueNotification(Subscription::create([
                'endpoint' => $suscripcion->endpoint,
                'keys' => ['p256dh' => $suscripcion->clave_p256dh, 'auth' => $suscripcion->clave_auth],
                // Cifrado estándar actual (RFC 8291). El antiguo "aesgcm" no lo acepta Safari/iPhone.
                'contentEncoding' => 'aes128gcm',
            ]), $contenido);
        }

        foreach ($webPush->flush() as $resultado) {
            if ($resultado->isSuccess()) {
                continue;
            }

            // 404/410: el usuario quitó el permiso o desinstaló; ese dispositivo ya no sirve
            if ($resultado->isSubscriptionExpired()) {
                SuscripcionPush::where('endpoint_hash', SuscripcionPush::huella($resultado->getEndpoint()))->delete();

                continue;
            }

            Log::warning('No se pudo enviar un aviso push', [
                'notificacion_id' => $notificacion->id,
                'motivo' => $resultado->getReason(),
            ]);
        }
    }

    // Pantalla que se abre al tocar el aviso
    private function pantallaDelAviso(Notificacion $notificacion): string
    {
        return match ($notificacion->tipo) {
            'solicitud_urgente' => '/donante/solicitudes',
            'cita' => '/donante/citas',
            // "Ya puedes donar otra vez": el inicio muestra si puede donar y las urgencias cercanas
            'recordatorio' => '/donante',
            default => '/',
        };
    }
}
