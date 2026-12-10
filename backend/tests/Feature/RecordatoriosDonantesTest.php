<?php

namespace Tests\Feature;

use App\Models\Cita;
use App\Models\Donante;
use App\Models\Notificacion;
use App\Models\Solicitud;
use App\Models\Usuario;
use Database\Seeders\DatosPruebaSeeder;
use Database\Seeders\RolSeeder;
use Database\Seeders\TipoSangreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

/**
 * Módulo 1 (Mayerli): avisos automáticos del programador de tareas.
 */
class RecordatoriosDonantesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([RolSeeder::class, TipoSangreSeeder::class, DatosPruebaSeeder::class]);
    }

    public function test_recuerda_una_sola_vez_las_citas_de_las_proximas_dos_horas(): void
    {
        $sofia = $this->donante('sofia');
        $pronto = $this->cita($sofia, Date::now()->addHour());
        $this->cita($this->donante('luis'), Date::now()->addHours(5));
        $this->cita($this->donante('ana'), Date::now()->addMinutes(30), 'cancelada');

        $this->artisan('donavida:recordar-citas')->expectsOutputToContain('enviados: 1')->assertSuccessful();
        $this->artisan('donavida:recordar-citas')->expectsOutputToContain('enviados: 0')->assertSuccessful();

        $aviso = Notificacion::where('tipo', 'cita')->sole();
        $this->assertSame($sofia->usuario_id, $aviso->usuario_id);
        $this->assertStringStartsWith('Tu cita es hoy a las '.$pronto->fecha_hora->copy()->setTimezone('America/La_Paz')->format('H:i'), $aviso->titulo);
        $this->assertNotNull($pronto->refresh()->recordatorio_enviado_at);
    }

    public function test_avisa_una_vez_cuando_el_donante_ya_puede_donar_otra_vez(): void
    {
        // Sofía donó hace 4 meses (ya puede); Luis hace 1 mes (todavía no)
        $this->artisan('donavida:avisar-puede-donar')->assertSuccessful();
        $this->artisan('donavida:avisar-puede-donar')->assertSuccessful();

        $sofia = $this->donante('sofia');
        $avisados = Notificacion::where('tipo', 'recordatorio')->pluck('usuario_id');
        $this->assertSame(1, $avisados->filter(fn (int $id) => $id === $sofia->usuario_id)->count());
        $this->assertNotContains($this->donante('luis')->usuario_id, $avisados);

        // Vuelve a donar y pasan otros 3 meses: se le avisa de nuevo
        $sofia->update(['fecha_ultima_donacion' => Date::today()->subMonths(3)->subDay()]);
        $this->artisan('donavida:avisar-puede-donar')->assertSuccessful();
        $this->assertSame(2, Notificacion::where('tipo', 'recordatorio')->where('usuario_id', $sofia->usuario_id)->count());
    }

    public function test_los_avisos_quedan_programados(): void
    {
        $this->artisan('schedule:list')
            ->expectsOutputToContain('donavida:recordar-citas')
            ->expectsOutputToContain('donavida:avisar-puede-donar')
            ->assertSuccessful();
    }

    public function test_en_el_hosting_los_avisos_salen_al_usar_la_api(): void
    {
        config(['app.tareas_en_peticiones' => true]);
        // 10:00 en Bolivia (14:00 UTC): ya pasó la hora del aviso "ya puedes donar"
        Date::setTestNow(Date::today()->setTime(14, 0));
        $sofia = $this->donante('sofia');
        $this->cita($sofia, Date::now()->addHour());

        $this->getJson('/api/tipos-sangre')->assertOk();
        $this->getJson('/api/tipos-sangre')->assertOk();

        // Una sola vez cada aviso, aunque haya varias peticiones
        $this->assertSame(1, Notificacion::where('tipo', 'cita')->count());
        $this->assertSame(1, Notificacion::where('tipo', 'recordatorio')->where('usuario_id', $sofia->usuario_id)->count());
    }

    public function test_el_aviso_puede_donar_espera_a_las_nueve_de_bolivia(): void
    {
        config(['app.tareas_en_peticiones' => true]);
        // 07:00 en Bolivia (11:00 UTC): todavía es temprano
        Date::setTestNow(Date::today()->setTime(11, 0));

        $this->getJson('/api/tipos-sangre')->assertOk();

        $this->assertSame(0, Notificacion::where('tipo', 'recordatorio')->count());
    }

    public function test_sin_la_variable_la_api_no_manda_avisos(): void
    {
        $this->cita($this->donante('sofia'), Date::now()->addHour());

        $this->getJson('/api/tipos-sangre')->assertOk();

        $this->assertSame(0, Notificacion::whereIn('tipo', ['cita', 'recordatorio'])->count());
    }

    private function donante(string $cuenta): Donante
    {
        return Usuario::where('email', $cuenta.'@donavida.test')->firstOrFail()->donante;
    }

    private function cita(Donante $donante, $fecha, string $estado = 'pendiente'): Cita
    {
        return Cita::create([
            'donante_id' => $donante->id,
            'solicitud_id' => Solicitud::firstOrFail()->id,
            'fecha_hora' => $fecha,
            'estado' => $estado,
        ]);
    }
}
