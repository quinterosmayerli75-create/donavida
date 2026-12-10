<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Módulo 1 (Mayerli): avisos automáticos.
 * Guarda qué recordatorios ya se enviaron para no repetirlos cada vez que corre el programador.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            // Cuándo se avisó al donante de que su cita es en unas horas
            $table->timestamp('recordatorio_enviado_at')->nullable()->after('observaciones');
        });

        Schema::table('donantes', function (Blueprint $table) {
            // Última donación por la que ya se le avisó "ya puedes donar otra vez"
            $table->date('aviso_puede_donar_para')->nullable()->after('fecha_ultima_donacion');
        });
    }

    public function down(): void
    {
        Schema::table('citas', fn (Blueprint $table) => $table->dropColumn('recordatorio_enviado_at'));
        Schema::table('donantes', fn (Blueprint $table) => $table->dropColumn('aviso_puede_donar_para'));
    }
};
