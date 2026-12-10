<?php

namespace App\Services;

use App\Models\Cita;
use App\Models\Donante;
use App\Models\Notificacion;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;

/**
 * Módulo 1 (Mayerli): avisos automáticos que manda el programador de tareas (scheduler).
 * Cada aviso se guarda en la campanita y, por eso, también llega como notificación push.
 */
class RecordatoriosDonantes
{
    /** Cuántas horas antes de la cita se avisa al donante */
    public const HORAS_ANTES_DE_LA_CITA = 2;

    /**
     * "Tu cita es hoy a las 14:30": para las citas reservadas que empiezan en las próximas 2 horas.
     *
     * @return int cuántos recordatorios se enviaron
     */
    public function recordarCitas(): int
    {
        $citas = Cita::whereIn('estado', Cita::RESERVADAS)
            ->whereNull('recordatorio_enviado_at')
            ->whereBetween('fecha_hora', [Date::now(), Date::now()->addHours(self::HORAS_ANTES_DE_LA_CITA)])
            ->with(['donante.usuario', 'solicitud.hospital', 'campana.hospital'])
            ->get();

        foreach ($citas as $cita) {
            $hora = $cita->fecha_hora->copy()->setTimezone('America/La_Paz')->format('H:i');
            $lugar = $cita->campana !== null
                ? "{$cita->campana->nombre} ({$cita->campana->lugar})"
                : $cita->solicitud->hospital->razon_social;

            // Se marca y se avisa juntos: si algo falla, en la próxima vuelta se intenta de nuevo
            DB::transaction(function () use ($cita, $hora, $lugar) {
                Notificacion::create([
                    'usuario_id' => $cita->donante->usuario_id,
                    'solicitud_id' => $cita->solicitud_id,
                    'tipo' => 'cita',
                    'titulo' => "Tu cita es hoy a las {$hora}",
                    'mensaje' => "Te esperamos en {$lugar}. Lleva tu carnet, come algo liviano y toma bastante agua.",
                ]);
                $cita->forceFill(['recordatorio_enviado_at' => Date::now()])->save();
            });
        }

        return $citas->count();
    }

    /**
     * "¡Ya puedes donar otra vez!": para los donantes que hoy cumplen los 3 meses desde su última donación.
     *
     * @return int cuántos avisos se enviaron
     */
    public function avisarQuePuedenDonar(): int
    {
        $donantes = Donante::whereNotNull('fecha_ultima_donacion')
            ->whereRelation('usuario', 'estado', 'activo')
            ->get()
            // Se compara en PHP (y no en SQL) para que funcione igual en MySQL y en SQLite (tests)
            ->filter(fn (Donante $donante) => $donante->puedeDonarHoy()
                && ($donante->aviso_puede_donar_para === null
                    || ! $donante->aviso_puede_donar_para->isSameDay($donante->fecha_ultima_donacion)));

        foreach ($donantes as $donante) {
            DB::transaction(function () use ($donante) {
                Notificacion::create([
                    'usuario_id' => $donante->usuario_id,
                    'tipo' => 'recordatorio',
                    'titulo' => '¡Ya puedes donar otra vez!',
                    'mensaje' => 'Pasaron '.Donante::MESES_ENTRE_DONACIONES.' meses desde tu última donación. Mira qué hospitales necesitan tu sangre.',
                ]);
                $donante->forceFill(['aviso_puede_donar_para' => $donante->fecha_ultima_donacion->toDateString()])->save();
            });
        }

        return $donantes->count();
    }
}
