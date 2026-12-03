<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\AvisoSolicitudUrgente;
use App\Models\Donante;
use App\Models\Solicitud;
use App\Services\EmparejamientoDonantes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

/**
 * @group Hospitales y solicitudes
 */
class SolicitudController extends Controller
{
    public function __construct(private readonly EmparejamientoDonantes $emparejamiento) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'solicitudes' => $this->solicitudesDelHospital($request)->with('tipoSangre')->latest('id')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $this->validarDatos($request, creando: true);
        $hospital = $request->user()->hospital;

        $publicacion = DB::transaction(function () use ($hospital, $datos) {
            $solicitud = $hospital->solicitudes()->create($datos)->refresh()->load('tipoSangre');
            // Solo los donantes compatibles que están dentro de su distancia máxima (módulo 2)
            $donantes = $this->emparejamiento->paraAvisar($solicitud->tipoSangre, $hospital);

            $notificaciones = $solicitud->notificaciones()->createMany($donantes->map(fn (Donante $donante) => [
                'usuario_id' => $donante->usuario_id,
                'tipo' => 'solicitud_urgente',
                'titulo' => 'Solicitud urgente de donación',
                'mensaje' => "{$hospital->razon_social} publicó una solicitud de donación. Consulta sus detalles en DonaVida.",
            ])->all());

            // Además de la app, correo para quienes activaron "Avisos por correo" (módulo 2).
            // afterCommit: si la transacción falla, no se envía ningún correo.
            $donantes->where('avisos_correo', true)->each(fn (Donante $donante) => Mail::to($donante->usuario->email)
                ->queue((new AvisoSolicitudUrgente($solicitud, $donante->usuario->nombre))->afterCommit()));

            return [
                'solicitud' => $solicitud,
                'notificaciones_creadas' => $notificaciones->count(),
            ];
        });

        return response()->json($publicacion, 201);
    }

    public function show(Request $request, string $solicitud): JsonResponse
    {
        return response()->json([
            'solicitud' => $this->solicitudesDelHospital($request)->findOrFail($solicitud)->load('tipoSangre'),
        ]);
    }

    public function update(Request $request, string $solicitud): JsonResponse
    {
        $actualizada = DB::transaction(function () use ($request, $solicitud) {
            $registro = $this->solicitudesDelHospital($request)->lockForUpdate()->findOrFail($solicitud);
            $this->verificarAbierta($registro);
            $datos = $this->validarDatos($request, creando: false);

            if (isset($datos['unidades_requeridas']) && $datos['unidades_requeridas'] < $registro->unidades_confirmadas) {
                throw ValidationException::withMessages([
                    'unidades_requeridas' => 'El total requerido debe ser igual o mayor que las unidades confirmadas.',
                ]);
            }

            if (isset($datos['tipo_sangre_id'])
                && (int) $datos['tipo_sangre_id'] !== $registro->tipo_sangre_id
                && ($registro->unidades_confirmadas > 0 || $registro->citas()->exists())) {
                throw ValidationException::withMessages([
                    'tipo_sangre_id' => 'El tipo de sangre queda fijado cuando la solicitud tiene citas o unidades confirmadas.',
                ]);
            }

            if (isset($datos['unidades_requeridas']) && (int) $datos['unidades_requeridas'] === $registro->unidades_confirmadas) {
                $datos['estado'] = Solicitud::CUBIERTA;
            }

            $registro->update($datos);

            return $registro->load('tipoSangre');
        });

        return response()->json(['solicitud' => $actualizada]);
    }

    public function destroy(Request $request, string $solicitud): JsonResponse
    {
        $cancelada = DB::transaction(function () use ($request, $solicitud) {
            $registro = $this->solicitudesDelHospital($request)->lockForUpdate()->findOrFail($solicitud);

            if ($registro->estado !== Solicitud::CANCELADA) {
                $this->verificarAbierta($registro);
                $registro->update(['estado' => Solicitud::CANCELADA]);
            }

            return $registro->load('tipoSangre');
        });

        return response()->json(['solicitud' => $cancelada]);
    }

    public function donantesCompatibles(Request $request, string $solicitud): JsonResponse
    {
        $registro = $this->solicitudesDelHospital($request)->findOrFail($solicitud);
        $this->verificarAbierta($registro);
        abort_unless($registro->fecha_limite->isFuture(), 409, 'La fecha límite de la solicitud ya pasó.');

        $hospital = $request->user()->hospital;

        return response()->json([
            'hospital' => [
                'id' => $hospital->id,
                'latitud' => (float) $hospital->latitud,
                'longitud' => (float) $hospital->longitud,
            ],
            'donantes' => $this->emparejamiento->ordenarPorDistancia($registro->tipoSangre, $hospital),
        ]);
    }

    private function solicitudesDelHospital(Request $request): HasMany
    {
        return $request->user()->hospital->solicitudes();
    }

    private function verificarAbierta(Solicitud $solicitud): void
    {
        abort_unless($solicitud->estado === Solicitud::ABIERTA, 409, 'La solicitud debe estar abierta.');
    }

    private function validarDatos(Request $request, bool $creando): array
    {
        $presencia = $creando ? ['required'] : ['sometimes', 'required'];

        $datos = $request->validate([
            'tipo_sangre_id' => [...$presencia, 'integer', 'exists:tipos_sangre,id'],
            'unidades_requeridas' => [...$presencia, 'integer', 'between:1,65535'],
            'prioridad' => ['sometimes', 'required', 'in:baja,media,alta,critica'],
            'motivo' => ['sometimes', 'nullable', 'string', 'max:16000'],
            'fecha_limite' => [...$presencia, 'date', 'after:now'],
        ], [
            'tipo_sangre_id.exists' => 'El tipo de sangre elegido no existe.',
            'fecha_limite.after' => 'La fecha límite debe ser futura.',
        ]);

        if (isset($datos['fecha_limite'])) {
            $datos['fecha_limite'] = Date::parse($datos['fecha_limite'])->setTimezone(config('app.timezone'));
        }

        return $datos;
    }
}
