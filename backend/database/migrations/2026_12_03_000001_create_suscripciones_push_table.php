<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Módulo 1 (Mayerli): suscripciones a notificaciones push.
 * Cada fila es un navegador o celular donde el usuario aceptó recibir avisos
 * (los que salen arriba de la pantalla aunque la app esté cerrada).
 * Un usuario puede tener varias: su celular, su computadora, etc.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suscripciones_push', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            // Dirección del servicio push del navegador (Google, Mozilla, Apple…). Puede ser muy larga.
            $table->text('endpoint');
            // Huella del endpoint para no guardar el mismo dispositivo dos veces
            $table->char('endpoint_hash', 64)->unique();
            // Claves que da el navegador para cifrar el mensaje
            $table->string('clave_p256dh', 255);
            $table->string('clave_auth', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suscripciones_push');
    }
};
