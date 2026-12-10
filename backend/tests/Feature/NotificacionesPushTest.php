<?php

namespace Tests\Feature;

use App\Jobs\EnviarNotificacionPush;
use App\Models\Notificacion;
use App\Models\SuscripcionPush;
use App\Models\TipoSangre;
use App\Models\Usuario;
use Database\Seeders\DatosPruebaSeeder;
use Database\Seeders\RolSeeder;
use Database\Seeders\TipoSangreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Módulo 1 (Mayerli): avisos push en el celular o la computadora.
 */
class NotificacionesPushTest extends TestCase
{
    use RefreshDatabase;

    private const SUSCRIPCION = '/api/notificaciones/push/suscripcion';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([RolSeeder::class, TipoSangreSeeder::class, DatosPruebaSeeder::class]);
    }

    public function test_entrega_la_clave_publica_solo_con_sesion(): void
    {
        config(['services.webpush.public_key' => 'clave-de-prueba']);

        $this->getJson('/api/notificaciones/push/clave')->assertUnauthorized();

        Sanctum::actingAs($this->usuario('sofia'));
        $this->getJson('/api/notificaciones/push/clave')->assertOk()->assertJson(['clave_publica' => 'clave-de-prueba']);
    }

    public function test_guarda_el_dispositivo_una_sola_vez_y_lo_pasa_a_la_cuenta_actual(): void
    {
        Sanctum::actingAs($this->usuario('sofia'));
        $this->postJson(self::SUSCRIPCION, $this->suscripcion())->assertCreated();
        $this->postJson(self::SUSCRIPCION, $this->suscripcion())->assertCreated();
        $this->assertSame(1, SuscripcionPush::count());

        // El mismo celular inicia sesión con otra cuenta: los avisos pasan a esa cuenta
        $luis = $this->usuario('luis');
        Sanctum::actingAs($luis);
        $this->postJson(self::SUSCRIPCION, $this->suscripcion())->assertCreated();
        $this->assertSame(1, SuscripcionPush::count());
        $this->assertSame($luis->id, SuscripcionPush::sole()->usuario_id);
    }

    public function test_valida_los_datos_del_dispositivo(): void
    {
        Sanctum::actingAs($this->usuario('sofia'));

        $this->postJson(self::SUSCRIPCION, [])->assertUnprocessable()
            ->assertJsonValidationErrors(['endpoint', 'keys.p256dh', 'keys.auth']);
        $this->postJson(self::SUSCRIPCION, $this->suscripcion(['endpoint' => 'http://inseguro.test/x']))
            ->assertUnprocessable()->assertJsonValidationErrors(['endpoint']);
    }

    public function test_solo_quita_el_dispositivo_del_propio_usuario(): void
    {
        Sanctum::actingAs($this->usuario('sofia'));
        $this->postJson(self::SUSCRIPCION, $this->suscripcion())->assertCreated();

        Sanctum::actingAs($this->usuario('luis'));
        $this->deleteJson(self::SUSCRIPCION, ['endpoint' => $this->suscripcion()['endpoint']])->assertOk();
        $this->assertSame(1, SuscripcionPush::count());

        Sanctum::actingAs($this->usuario('sofia'));
        $this->deleteJson(self::SUSCRIPCION, ['endpoint' => $this->suscripcion()['endpoint']])->assertOk();
        $this->assertSame(0, SuscripcionPush::count());
    }

    public function test_cada_aviso_de_una_solicitud_nueva_se_envia_por_push(): void
    {
        Queue::fake();
        Sanctum::actingAs($this->usuario('central'));

        $this->postJson('/api/hospital/solicitudes', [
            'tipo_sangre_id' => TipoSangre::where('codigo', 'A+')->sole()->id,
            'unidades_requeridas' => 2,
            'fecha_limite' => Date::now()->addDays(2)->toIso8601String(),
        ])->assertCreated();

        $avisos = Notificacion::where('tipo', 'solicitud_urgente')->pluck('id');
        $this->assertNotEmpty($avisos);
        Queue::assertPushed(EnviarNotificacionPush::class, $avisos->count());
        $avisos->each(fn (int $id) => Queue::assertPushed(
            EnviarNotificacionPush::class,
            fn (EnviarNotificacionPush $trabajo) => $trabajo->notificacionId === $id,
        ));
    }

    public function test_sin_claves_configuradas_el_envio_no_falla(): void
    {
        config(['services.webpush.public_key' => null, 'services.webpush.private_key' => null]);
        $sofia = $this->usuario('sofia');
        $sofia->suscripcionesPush()->create([
            'endpoint' => $this->suscripcion()['endpoint'],
            'endpoint_hash' => SuscripcionPush::huella($this->suscripcion()['endpoint']),
            'clave_p256dh' => 'x',
            'clave_auth' => 'y',
        ]);

        // La cola de los tests es síncrona: se ejecuta el envío al crear el aviso
        $sofia->notificaciones()->create(['tipo' => 'sistema', 'titulo' => 'Hola', 'mensaje' => 'Prueba']);

        $this->assertSame(1, SuscripcionPush::count());
    }

    private function usuario(string $cuenta): Usuario
    {
        return Usuario::where('email', $cuenta.'@donavida.test')->firstOrFail();
    }

    private function suscripcion(array $cambios = []): array
    {
        return array_merge([
            'endpoint' => 'https://fcm.googleapis.com/fcm/send/dispositivo-de-prueba',
            'keys' => ['p256dh' => 'BClavePublicaDelNavegador', 'auth' => 'ClaveAuth'],
        ], $cambios);
    }
}
