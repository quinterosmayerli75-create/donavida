<?php

namespace Tests\Feature;

use App\Mail\RecuperarContrasena;
use App\Models\Usuario;
use Database\Seeders\DatosPruebaSeeder;
use Database\Seeders\RolSeeder;
use Database\Seeders\TipoSangreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Módulo 1 (Mayerli): "Olvidé mi contraseña".
 */
class RecuperacionContrasenaTest extends TestCase
{
    use RefreshDatabase;

    private const NUEVA = 'NuevaClave#2026';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([RolSeeder::class, TipoSangreSeeder::class, DatosPruebaSeeder::class]);
        Mail::fake();
    }

    public function test_envia_el_enlace_y_no_revela_si_el_correo_existe(): void
    {
        $existe = $this->postJson('/api/contrasena/olvide', ['email' => 'sofia@donavida.test'])->assertOk()->json('mensaje');
        $noExiste = $this->postJson('/api/contrasena/olvide', ['email' => 'nadie@donavida.test'])->assertOk()->json('mensaje');

        $this->assertSame($existe, $noExiste);
        Mail::assertQueued(RecuperarContrasena::class, 1);
        Mail::assertQueued(RecuperarContrasena::class, fn (RecuperarContrasena $correo) => $correo->hasTo('sofia@donavida.test')
            && str_starts_with($correo->enlace, config('app.frontend_url').'/restablecer-contrasena?token='));
    }

    public function test_no_manda_otro_correo_en_menos_de_un_minuto(): void
    {
        $this->postJson('/api/contrasena/olvide', ['email' => 'sofia@donavida.test'])->assertOk();
        $this->postJson('/api/contrasena/olvide', ['email' => 'sofia@donavida.test'])->assertOk();

        Mail::assertQueued(RecuperarContrasena::class, 1);
    }

    public function test_cambia_la_contrasena_cierra_sesiones_y_el_enlace_sirve_una_vez(): void
    {
        $sofia = $this->usuario('sofia');
        $sofia->createToken('sesion-vieja');
        $token = $this->tokenDelCorreo('sofia@donavida.test');

        $this->postJson('/api/contrasena/restablecer', $this->datos($token, 'sofia@donavida.test'))->assertOk();

        $sofia->refresh();
        $this->assertTrue(Hash::check(self::NUEVA, $sofia->password));
        $this->assertSame(0, $sofia->tokens()->count());
        $this->postJson('/api/login', ['email' => 'sofia@donavida.test', 'password' => self::NUEVA])->assertOk();

        // El mismo enlace ya no sirve
        $this->postJson('/api/contrasena/restablecer', $this->datos($token, 'sofia@donavida.test'))->assertUnprocessable();
    }

    public function test_rechaza_enlaces_falsos_y_contrasenas_debiles(): void
    {
        $token = $this->tokenDelCorreo('sofia@donavida.test');

        $this->postJson('/api/contrasena/restablecer', $this->datos('token-inventado', 'sofia@donavida.test'))->assertUnprocessable();
        // El token de Sofía no sirve para la cuenta de otra persona
        $this->postJson('/api/contrasena/restablecer', $this->datos($token, 'luis@donavida.test'))->assertUnprocessable();
        $this->postJson('/api/contrasena/restablecer', [
            'token' => $token, 'email' => 'sofia@donavida.test', 'password' => '123', 'password_confirmation' => '123',
        ])->assertUnprocessable()->assertJsonValidationErrors('password');
    }

    private function tokenDelCorreo(string $email): string
    {
        $this->postJson('/api/contrasena/olvide', ['email' => $email])->assertOk();
        $enlace = null;
        Mail::assertQueued(RecuperarContrasena::class, function (RecuperarContrasena $correo) use (&$enlace) {
            $enlace = $correo->enlace;

            return true;
        });
        parse_str((string) parse_url($enlace, PHP_URL_QUERY), $parametros);

        return $parametros['token'];
    }

    private function datos(string $token, string $email): array
    {
        return ['token' => $token, 'email' => $email, 'password' => self::NUEVA, 'password_confirmation' => self::NUEVA];
    }

    private function usuario(string $cuenta): Usuario
    {
        return Usuario::where('email', $cuenta.'@donavida.test')->firstOrFail();
    }
}
