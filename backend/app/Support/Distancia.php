<?php

namespace App\Support;

/**
 * Distancia en kilómetros entre dos puntos del mapa (fórmula de Haversine).
 * Considera la Tierra como una esfera de 6371 km de radio; para distancias dentro
 * de una ciudad el error es de metros.
 */
class Distancia
{
    public const RADIO_TIERRA_KM = 6371;

    public static function km(float $latitud1, float $longitud1, float $latitud2, float $longitud2): float
    {
        $lat1 = deg2rad($latitud1);
        $lat2 = deg2rad($latitud2);
        $diferenciaLatitud = $lat2 - $lat1;
        $diferenciaLongitud = deg2rad($longitud2 - $longitud1);

        $haversine = sin($diferenciaLatitud / 2) ** 2
            + cos($lat1) * cos($lat2) * sin($diferenciaLongitud / 2) ** 2;

        return 2 * self::RADIO_TIERRA_KM * asin(sqrt(min(1, $haversine)));
    }

    /** Igual que km(), pero devuelve null si falta alguna coordenada. */
    public static function kmEntre(mixed $latitud1, mixed $longitud1, mixed $latitud2, mixed $longitud2): ?float
    {
        if ($latitud1 === null || $longitud1 === null || $latitud2 === null || $longitud2 === null) {
            return null;
        }

        return self::km((float) $latitud1, (float) $longitud1, (float) $latitud2, (float) $longitud2);
    }
}
