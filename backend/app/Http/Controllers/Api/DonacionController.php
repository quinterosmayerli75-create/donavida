<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Donacion;
use App\Services\GestionCitas;
use App\Support\Reglas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Citas, donaciones y campañas
 */
class DonacionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json(['donaciones' => Donacion::whereHas('cita',
            fn ($query) => $query->delHospital($request->user()->hospital->id))
            ->with(['donante.usuario:id,nombre', 'donante.tipoSangre', 'cita'])
            ->latest('fecha_donacion')->get()]);
    }

    public function store(Request $request, string $cita, GestionCitas $gestion): JsonResponse
    {
        $registro = Cita::delHospital($request->user()->hospital->id)->findOrFail($cita);
        $datos = $request->validate([
            'volumen_ml' => ['sometimes', 'required', 'integer', 'between:1,65535'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
            // Opcionales (los usa el historial del donante): si no se envían, queda "sangre total" y sin nombre
            'tipo' => ['sometimes', 'required', 'in:sangre_total,plaquetas'],
            'atendido_por' => ['nullable', 'string', 'max:120', Reglas::LETRAS],
        ], ['atendido_por.regex' => 'El nombre de quien atendió solo puede tener letras.']);

        return response()->json(['donacion' => $gestion->registrarDonacion($registro, $datos)], 201);
    }
}
