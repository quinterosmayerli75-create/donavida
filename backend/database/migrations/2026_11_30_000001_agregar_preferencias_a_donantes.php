<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Módulo 2: Donantes (Maya)
 * Preferencias del donante que se editan en "Mi perfil":
 *  - distancia_maxima_km: solo recibe avisos de hospitales a esa distancia o menos.
 *  - avisos_correo: si además de la app quiere recibir los avisos por correo.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donantes', function (Blueprint $table) {
            $table->unsignedTinyInteger('distancia_maxima_km')->default(10)->after('disponible');
            $table->boolean('avisos_correo')->default(true)->after('distancia_maxima_km');
        });
    }

    public function down(): void
    {
        Schema::table('donantes', function (Blueprint $table) {
            $table->dropColumn(['distancia_maxima_km', 'avisos_correo']);
        });
    }
};
