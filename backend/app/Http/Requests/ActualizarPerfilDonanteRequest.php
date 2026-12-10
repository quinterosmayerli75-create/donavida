<?php

namespace App\Http\Requests;

use App\Models\Donante;
use App\Support\Reglas;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Módulo 2: Donantes (Maya)
 * Reglas para PUT /api/donante/perfil
 *
 * Todos los campos son "sometimes": el donante puede enviar solo lo que quiere cambiar
 * (por ejemplo, solo la ubicación o solo la disponibilidad).
 * El CI no se puede cambiar: es su documento de identidad.
 */
class ActualizarPerfilDonanteRequest extends FormRequest
{
    public function authorize(): bool
    {
        // El permiso ya lo controla el middleware rol:donante en la ruta.
        return true;
    }

    public function rules(): array
    {
        // Misma regla de edad que en el registro: 18 a 60 años (Ley 1687, art. 19)
        $fechaMaximaNacimiento = Carbon::today()->subYears(Donante::EDAD_MINIMA)->toDateString();
        $fechaMinimaNacimiento = Carbon::today()->subYears(Donante::EDAD_MAXIMA + 1)->addDay()->toDateString();

        return [
            // Datos de la tabla usuarios
            // Mismas reglas que el registro (app/Support/Reglas.php): nombres solo letras, teléfono solo números
            'nombre' => ['sometimes', 'required', 'string', 'max:100', Reglas::LETRAS],
            'telefono' => ['sometimes', ...Reglas::telefono()],

            // Datos de la tabla donantes
            'apellidos' => ['sometimes', 'required', 'string', 'max:100', Reglas::LETRAS],
            // El grupo sanguíneo no lo cambia el donante: decide a quién se avisa de cada urgencia
            // y un cambio por error pondría en riesgo a un paciente. Solo el administrador lo corrige.
            'tipo_sangre_id' => ['prohibited'],
            'fecha_nacimiento' => [
                'sometimes',
                'required',
                'date',
                'before_or_equal:' . $fechaMaximaNacimiento,
                'after_or_equal:' . $fechaMinimaNacimiento,
            ],
            'sexo' => ['sometimes', 'required', 'in:F,M'],
            'peso_kg' => ['sometimes', 'nullable', 'numeric', 'min:30', 'max:250'],
            'direccion' => ['sometimes', 'nullable', 'string', 'max:200'],
            'zona' => ['sometimes', 'nullable', 'string', 'max:100'],
            // La ubicación va en pareja: si envía la latitud, también debe enviar la longitud.
            // (Sin "sometimes", para que required_with se revise aunque falte uno de los dos.)
            'latitud' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitud'],
            'longitud' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitud'],
            'disponible' => ['sometimes', 'required', 'boolean'],

            // Preferencias de avisos
            'distancia_maxima_km' => ['sometimes', 'required', 'integer', 'between:1,50'],
            'avisos_correo' => ['sometimes', 'required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            ...Reglas::mensajes(),
            'fecha_nacimiento.before_or_equal' => 'Debes tener al menos 18 años para ser donante.',
            'fecha_nacimiento.after_or_equal' => 'Solo pueden donar personas de hasta 60 años.',
            'tipo_sangre_id.prohibited' => 'El grupo sanguíneo no se puede cambiar. Si está mal, pide al administrador que lo corrija.',
            'distancia_maxima_km.between' => 'La distancia máxima debe estar entre 1 y 50 km.',
            'latitud.required_with' => 'Falta la latitud de tu ubicación.',
            'longitud.required_with' => 'Falta la longitud de tu ubicación.',
        ];
    }
}
