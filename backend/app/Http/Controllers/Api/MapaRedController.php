<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donante;
use App\Models\Hospital;
use App\Models\Solicitud;
use App\Services\EmparejamientoDonantes;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;

/**
 * Módulo 1 (Mayerli): mapa de la red para el administrador.
 * Muestra dónde se pide sangre y dónde hay donantes disponibles, para saber
 * en qué zonas conviene hacer una campaña.
 *
 * @group Administrador
 */
class MapaRedController extends Controller
{
    /**
     * Los donantes se agrupan en cuadros de ~1 km (2 decimales de latitud/longitud):
     * así el administrador ve cuántos hay en cada sector sin ver la casa de nadie.
     */
    private const DECIMALES_AGRUPACION = 2;

    public function __construct(private readonly EmparejamientoDonantes $emparejamiento) {}

    /**
     * GET /api/admin/mapa
     */
    public function __invoke(): JsonResponse
    {
        $abiertas = Solicitud::where('estado', Solicitud::ABIERTA)->where('fecha_limite', '>', now())->get();

        $hospitales = Hospital::where('verificado', true)
            ->whereRelation('usuario', 'estado', 'activo')
            ->get(['id', 'razon_social', 'zona', 'latitud', 'longitud'])
            ->map(function (Hospital $hospital) use ($abiertas) {
                $suyas = $abiertas->where('hospital_id', $hospital->id);

                return [
                    'id' => $hospital->id,
                    'razon_social' => $hospital->razon_social,
                    'zona' => $hospital->zona,
                    'latitud' => (float) $hospital->latitud,
                    'longitud' => (float) $hospital->longitud,
                    'solicitudes_abiertas' => $suyas->count(),
                    'unidades_faltantes' => $suyas->sum(fn (Solicitud $s) => max(0, $s->unidades_requeridas - $s->unidades_confirmadas)),
                ];
            })
            ->values();

        $donantes = Donante::where('disponible', true)
            ->whereRelation('usuario', 'estado', 'activo')
            ->get(['id', 'zona', 'latitud', 'longitud', 'fecha_ultima_donacion']);

        return response()->json([
            'hospitales' => $hospitales,
            'sectores_donantes' => $this->agruparDonantes($donantes),
            'cobertura' => $this->coberturaPorHospital($abiertas),
        ]);
    }

    /** Cantidad de donantes disponibles por sector de ~1 km */
    private function agruparDonantes(Collection $donantes): Collection
    {
        return $donantes
            ->filter(fn (Donante $donante) => $donante->latitud !== null && $donante->longitud !== null)
            ->groupBy(fn (Donante $donante) => round((float) $donante->latitud, self::DECIMALES_AGRUPACION).','
                .round((float) $donante->longitud, self::DECIMALES_AGRUPACION))
            ->map(function (Collection $grupo, string $clave) {
                [$latitud, $longitud] = array_map('floatval', explode(',', $clave));

                return [
                    'latitud' => $latitud,
                    'longitud' => $longitud,
                    'donantes' => $grupo->count(),
                    'pueden_donar_hoy' => $grupo->filter(fn (Donante $donante) => $donante->puedeDonarHoy())->count(),
                ];
            })
            ->values();
    }

    /**
     * Para cada hospital con pedidos abiertos: cuántos donantes distintos recibirían el aviso
     * (compatibles, que pueden donar hoy y dentro de su distancia máxima, igual que al publicar).
     * Si hay menos donantes que unidades que faltan, conviene hacer una campaña en esa zona.
     */
    private function coberturaPorHospital(Collection $abiertas): Collection
    {
        return $abiertas->load(['tipoSangre', 'hospital'])
            ->groupBy('hospital_id')
            ->map(function (Collection $solicitudes) {
                $hospital = $solicitudes->first()->hospital;
                $donantes = $solicitudes
                    ->flatMap(fn (Solicitud $solicitud) => $this->emparejamiento->paraAvisar($solicitud->tipoSangre, $hospital)->pluck('id'))
                    ->unique()
                    ->count();
                $faltantes = $solicitudes->sum(fn (Solicitud $s) => max(0, $s->unidades_requeridas - $s->unidades_confirmadas));

                return [
                    'hospital' => $hospital->razon_social,
                    'zona' => $hospital->zona,
                    'grupos' => $solicitudes->pluck('tipoSangre.codigo')->unique()->values(),
                    'unidades_faltantes' => $faltantes,
                    'donantes_que_reciben_aviso' => $donantes,
                    'necesita_campana' => $donantes < $faltantes,
                ];
            })
            ->sortBy(fn (array $fila) => $fila['donantes_que_reciben_aviso'] - $fila['unidades_faltantes'])
            ->values();
    }
}
