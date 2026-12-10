<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Módulo 1 (Mayerli): un navegador o celular donde el usuario activó los avisos push.
 */
class SuscripcionPush extends Model
{
    protected $table = 'suscripciones_push';

    protected $fillable = [
        'usuario_id',
        'endpoint',
        'endpoint_hash',
        'clave_p256dh',
        'clave_auth',
    ];

    protected $hidden = [
        'endpoint',
        'endpoint_hash',
        'clave_p256dh',
        'clave_auth',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public static function huella(string $endpoint): string
    {
        return hash('sha256', $endpoint);
    }
}
