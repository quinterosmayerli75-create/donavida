<?php

namespace App\Http\Middleware;

use App\Services\RecordatoriosDonantes;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Avisos automáticos sin el servicio "tareas" (schedule:work).
 *
 * En el hosting gratis no se puede tener un servicio aparte para el programador de tareas.
 * Con TAREAS_EN_PETICIONES=true, después de responder a una petición de la API se revisa
 * si toca mandar los recordatorios. La página del donante consulta la API cada minuto,
 * así que mientras alguien use DonaVida los avisos salen solos.
 *
 * Los dos recordatorios marcan lo que ya avisaron (RecordatoriosDonantes), por eso
 * revisarlos de más nunca manda avisos repetidos.
 */
class TareasEnPeticiones
{
    /** Desde qué hora de Bolivia se manda el aviso "¡Ya puedes donar otra vez!" */
    public const HORA_AVISO_PUEDE_DONAR = 9;

    public function __construct(private readonly RecordatoriosDonantes $recordatorios) {}

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    /** Se ejecuta después de enviar la respuesta: la petición no se vuelve más lenta */
    public function terminate(Request $request, Response $response): void
    {
        if (! config('app.tareas_en_peticiones')) {
            return;
        }

        try {
            // Cache::add solo guarda la clave si no existe: así una sola petición hace la revisión
            // Cada cuántos segundos, como mucho, se revisan las citas (TAREAS_CADA_SEGUNDOS, 300 = 5 min)
            if (Cache::add('tareas:recordar-citas', true, max(10, (int) config('app.tareas_cada_segundos')))) {
                $this->recordatorios->recordarCitas();
            }

            $ahora = Date::now('America/La_Paz');
            if ($ahora->hour >= self::HORA_AVISO_PUEDE_DONAR
                && Cache::add('tareas:avisar-puede-donar:'.$ahora->toDateString(), true, 60 * 60 * 24)) {
                $this->recordatorios->avisarQuePuedenDonar();
            }
        } catch (Throwable $error) {
            // Un fallo en los avisos nunca debe romper la página: se anota en el registro y listo
            report($error);
        }
    }
}
