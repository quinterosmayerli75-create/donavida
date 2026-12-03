<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cita extends Model
{
    public const RESERVADAS = ['pendiente', 'confirmada'];

    protected $table = 'citas';

    protected $fillable = [
        'donante_id',
        'solicitud_id',
        'campana_id',
        'fecha_hora',
        'estado',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_hora' => 'datetime',
            'recordatorio_enviado_at' => 'datetime',
        ];
    }

    public function donante(): BelongsTo
    {
        return $this->belongsTo(Donante::class, 'donante_id');
    }

    public function solicitud(): BelongsTo
    {
        return $this->belongsTo(Solicitud::class, 'solicitud_id');
    }

    public function campana(): BelongsTo
    {
        return $this->belongsTo(Campana::class, 'campana_id');
    }

    public function donacion(): HasOne
    {
        return $this->hasOne(Donacion::class, 'cita_id');
    }

    /**
     * Número de turno: posición de esta cita entre las citas (no canceladas) del mismo
     * origen —la misma solicitud o la misma campaña— y del mismo día en hora de Bolivia,
     * ordenadas por hora. Una cita cancelada no tiene turno (null).
     */
    public function numeroTurno(): ?int
    {
        if ($this->estado === 'cancelada') {
            return null;
        }

        $dia = $this->fecha_hora->copy()->setTimezone('America/La_Paz');

        return self::query()
            ->where($this->solicitud_id !== null ? 'solicitud_id' : 'campana_id', $this->solicitud_id ?? $this->campana_id)
            ->where('estado', '!=', 'cancelada')
            ->whereBetween('fecha_hora', [$dia->copy()->startOfDay()->utc(), $dia->copy()->endOfDay()->utc()])
            ->where(fn (Builder $antes) => $antes
                ->where('fecha_hora', '<', $this->fecha_hora)
                ->orWhere(fn (Builder $misma) => $misma->where('fecha_hora', $this->fecha_hora)->where('id', '<=', $this->id)))
            ->count();
    }

    public function scopeDelHospital(Builder $query, int $hospitalId): Builder
    {
        return $query->where(fn (Builder $origen) => $origen
            ->whereHas('solicitud', fn (Builder $solicitud) => $solicitud->where('hospital_id', $hospitalId))
            ->orWhereHas('campana', fn (Builder $campana) => $campana->where('hospital_id', $hospitalId)));
    }
}
