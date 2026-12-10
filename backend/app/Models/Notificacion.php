<?php

namespace App\Models;

use App\Jobs\EnviarNotificacionPush;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notificacion extends Model
{
    protected $table = 'notificaciones';

    protected $fillable = [
        'usuario_id',
        'solicitud_id',
        'tipo',
        'titulo',
        'mensaje',
        'leida',
        'fecha_lectura',
    ];

    protected function casts(): array
    {
        return [
            'leida' => 'boolean',
            'fecha_lectura' => 'datetime',
        ];
    }

    /**
     * Cada aviso nuevo de la campanita también se manda como notificación push
     * (la que sale arriba en el celular aunque la app esté cerrada). Se hace aquí
     * para que sirva para todos los avisos sin tocar cada controlador.
     */
    protected static function booted(): void
    {
        static::created(function (Notificacion $notificacion) {
            EnviarNotificacionPush::dispatch($notificacion->id);
        });
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function solicitud(): BelongsTo
    {
        return $this->belongsTo(Solicitud::class, 'solicitud_id');
    }
}
