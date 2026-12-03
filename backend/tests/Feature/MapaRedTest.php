<?php

namespace Tests\Feature;

use App\Models\TipoSangre;
use App\Models\Usuario;
use Database\Seeders\DatosPruebaSeeder;
use Database\Seeders\RolSeeder;
use Database\Seeders\TipoSangreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Date;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Módulo 1 (Mayerli): mapa de la red del administrador.
 */
class MapaRedTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([RolSeeder::class, TipoSangreSeeder::class, DatosPruebaSeeder::class]);
    }

    public function test_solo_el_administrador_ve_el_mapa(): void
    {
        $this->getJson('/api/admin/mapa')->assertUnauthorized();
        Sanctum::actingAs($this->usuario('sofia'));
        $this->getJson('/api/admin/mapa')->assertForbidden();
        Sanctum::actingAs($this->usuario('central'));
        $this->getJson('/api/admin/mapa')->assertForbidden();
    }

    public function test_muestra_cobertura_y_agrupa_a_los_donantes_sin_su_ubicacion_exacta(): void
    {
        $central = $this->usuario('central')->hospital;
        $central->solicitudes()->create([
            'tipo_sangre_id' => TipoSangre::where('codigo', 'A+')->sole()->id,
            'unidades_requeridas' => 5,
            'fecha_limite' => Date::now()->addDay(),
        ]);

        Sanctum::actingAs($this->usuario('admin'));
        $respuesta = $this->getJson('/api/admin/mapa')->assertOk()
            ->assertJsonPath('cobertura.0.hospital', $central->razon_social)
            // 3 unidades de la solicitud de los datos de prueba + 5 de la nueva
            ->assertJsonPath('cobertura.0.unidades_faltantes', 8);

        // Cada sector tiene como máximo 2 decimales: no se puede ubicar la casa de un donante
        foreach ($respuesta->json('sectores_donantes') as $sector) {
            $this->assertSame(round($sector['latitud'], 2), $sector['latitud']);
            $this->assertSame(round($sector['longitud'], 2), $sector['longitud']);
        }
        $this->assertArrayNotHasKey('id', $respuesta->json('sectores_donantes.0') ?? []);
    }

    private function usuario(string $cuenta): Usuario
    {
        return Usuario::where('email', $cuenta.'@donavida.test')->firstOrFail();
    }
}
