<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Módulo 2: Donantes (Maya), sobre la tabla donaciones (módulo 4)
 * Datos que muestra el historial del donante:
 *  - tipo: sangre total o plaquetas (las donaciones anteriores quedan como sangre total).
 *  - atendido_por: nombre del personal que atendió la donación (opcional).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donaciones', function (Blueprint $table) {
            $table->enum('tipo', ['sangre_total', 'plaquetas'])->default('sangre_total')->after('fecha_donacion');
            $table->string('atendido_por', 120)->nullable()->after('volumen_ml');
        });
    }

    public function down(): void
    {
        Schema::table('donaciones', function (Blueprint $table) {
            $table->dropColumn(['tipo', 'atendido_por']);
        });
    }
};
