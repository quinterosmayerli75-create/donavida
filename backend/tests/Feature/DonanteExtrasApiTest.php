<?php

namespace Tests\Feature;

use App\Mail\AvisoSolicitudUrgente;
use App\Models\Campana;
use App\Models\Cita;
use App\Models\Donacion;
use App\Models\Donante;
use App\Models\Hospital;
use App\Models\Rol;
use App\Models\TipoSangre;
use App\Models\Usuario;
use Carbon\Carbon;
use Database\Seeders\RolSeeder;
use Database\Seeders\TipoSangreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Módulo 2: Donantes (Maya) — partes agregadas después del diseño:
 * distancia máxima, avisos por correo, puntos de donación cerca, certificado PDF,
 * tipo de donación / quién atendió y número de turno.
 */
class DonanteExtrasApiTest extends TestCase
{
    use RefreshDatabase;

    // Hospital en el centro de Cochabamba
    private const LAT_HOSPITAL = -17.3935;
    private const LNG_HOSPITAL = -66.1570;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RolSeeder::class, TipoSangreSeeder::class]);
    }

    // ---------- Ayudantes ----------

    private function crearDonante(array $datos = [], string $codigo = 'O-'): Donante
    {
        $usuario = Usuario::create([
            'rol_id' => Rol::where('nombre', Rol::DONANTE)->first()->id,
            'nombre' => 'Ana',
            'email' => 'ana'.uniqid().'@prueba.test',
            'telefono' => '70000001',
            'password' => 'password123',
        ]);

        return Donante::create(array_merge([
            'usuario_id' => $usuario->id,
            'tipo_sangre_id' => TipoSangre::where('codigo', $codigo)->first()->id,
            'apellidos' => 'Rojas',
            'ci' => (string) random_int(1000000, 9999999),
            'fecha_nacimiento' => Carbon::today()->subYears(25)->toDateString(),
            'sexo' => 'F',
            'disponible' => true,
        ], $datos))->refresh();
    }

    private function crearHospital(): Hospital
    {
        $usuario = Usuario::create([
            'rol_id' => Rol::where('nombre', Rol::HOSPITAL)->first()->id,
            'nombre' => 'Hospital Prueba',
            'email' => 'hospital'.uniqid().'@prueba.test',
            'telefono' => '44000000',
            'password' => 'password123',
        ]);

        return Hospital::create([
            'usuario_id' => $usuario->id,
            'razon_social' => 'Hospital Prueba',
            'nit' => (string) random_int(100000000, 999999999),
            'direccion' => 'Calle 1',
            'latitud' => self::LAT_HOSPITAL,
            'longitud' => self::LNG_HOSPITAL,
            'telefono_contacto' => '44000000',
            'verificado' => true,
        ]);
    }

    private function crearCampana(Hospital $hospital, array $datos = []): Campana
    {
        return Campana::create(array_merge([
            'hospital_id' => $hospital->id,
            'nombre' => 'Campaña',
            'lugar' => 'Plaza',
            'fecha' => Carbon::today()->addDays(3)->toDateString(),
            'hora_inicio' => '08:00:00',
            'hora_fin' => '12:00:00',
            'cupos' => 10,
        ], $datos));
    }

    private function crearDonacion(Donante $donante, Hospital $hospital, array $datos = []): Donacion
    {
        $campana = $this->crearCampana($hospital, ['fecha' => '2026-01-10', 'estado' => 'finalizada']);
        $cita = Cita::create([
            'donante_id' => $donante->id,
            'campana_id' => $campana->id,
            'fecha_hora' => '2026-01-10 09:00:00',
            'estado' => 'asistio',
        ]);

        return Donacion::create(array_merge([
            'cita_id' => $cita->id,
            'donante_id' => $donante->id,
            'fecha_donacion' => '2026-01-10 09:00:00',
        ], $datos));
    }

    // ---------- Distancia máxima y avisos por correo ----------

    public function test_el_perfil_trae_y_guarda_las_preferencias(): void
    {
        $donante = $this->crearDonante();
        Sanctum::actingAs($donante->usuario);

        $this->getJson('/api/donante/perfil')
            ->assertJsonPath('perfil.distancia_maxima_km', 10)
            ->assertJsonPath('perfil.avisos_correo', true);

        $this->putJson('/api/donante/perfil', ['distancia_maxima_km' => 25, 'avisos_correo' => false])
            ->assertOk()
            ->assertJsonPath('perfil.distancia_maxima_km', 25)
            ->assertJsonPath('perfil.avisos_correo', false);
    }

    public function test_la_distancia_maxima_debe_estar_entre_1_y_50(): void
    {
        Sanctum::actingAs($this->crearDonante()->usuario);

        $this->putJson('/api/donante/perfil', ['distancia_maxima_km' => 0])->assertStatus(422)->assertJsonValidationErrors('distancia_maxima_km');
        $this->putJson('/api/donante/perfil', ['distancia_maxima_km' => 80])->assertStatus(422)->assertJsonValidationErrors('distancia_maxima_km');
    }

    public function test_al_publicar_una_solicitud_solo_se_avisa_dentro_de_la_distancia_y_se_envia_correo(): void
    {
        Mail::fake();
        $hospital = $this->crearHospital();

        // ~1 km del hospital, acepta 10 km, con correo
        $cerca = $this->crearDonante(['latitud' => -17.3845, 'longitud' => -66.1570]);
        // ~1 km, pero sin correo
        $cercaSinCorreo = $this->crearDonante(['latitud' => -17.3845, 'longitud' => -66.1570, 'avisos_correo' => false]);
        // ~11 km del hospital: fuera de sus 10 km
        $lejos = $this->crearDonante(['latitud' => -17.2945, 'longitud' => -66.1570]);
        // ~11 km, pero acepta hasta 20 km
        $lejosAcepta = $this->crearDonante(['latitud' => -17.2945, 'longitud' => -66.1570, 'distancia_maxima_km' => 20]);
        // Sin ubicación: no se puede medir, se le avisa igual
        $sinUbicacion = $this->crearDonante();

        Sanctum::actingAs($hospital->usuario);
        $this->postJson('/api/hospital/solicitudes', [
            'tipo_sangre_id' => TipoSangre::where('codigo', 'O+')->first()->id,
            'unidades_requeridas' => 2,
            'fecha_limite' => Carbon::now()->addDay()->toISOString(),
        ])->assertCreated()->assertJsonPath('notificaciones_creadas', 4);

        $avisados = \App\Models\Notificacion::pluck('usuario_id')->all();
        $this->assertContains($cerca->usuario_id, $avisados);
        $this->assertContains($cercaSinCorreo->usuario_id, $avisados);
        $this->assertContains($lejosAcepta->usuario_id, $avisados);
        $this->assertContains($sinUbicacion->usuario_id, $avisados);
        $this->assertNotContains($lejos->usuario_id, $avisados);

        // Correo solo a quienes tienen "avisos por correo" (todos menos $cercaSinCorreo)
        Mail::assertQueued(AvisoSolicitudUrgente::class, 3);
        Mail::assertQueued(AvisoSolicitudUrgente::class, fn ($correo) => $correo->hasTo($cerca->usuario->email));
        Mail::assertNotQueued(AvisoSolicitudUrgente::class, fn ($correo) => $correo->hasTo($cercaSinCorreo->usuario->email));
    }

    // ---------- Puntos de donación cerca ----------

    public function test_puntos_cercanos_ordenados_y_dentro_de_la_distancia_maxima(): void
    {
        $hospital = $this->crearHospital();
        $donante = $this->crearDonante(['latitud' => self::LAT_HOSPITAL, 'longitud' => self::LNG_HOSPITAL]);

        $this->crearCampana($hospital, ['nombre' => 'A 4 km', 'latitud' => -17.3575, 'longitud' => self::LNG_HOSPITAL]);
        $this->crearCampana($hospital, ['nombre' => 'En el hospital']); // sin ubicación propia: usa la del hospital (0 km)
        $this->crearCampana($hospital, ['nombre' => 'A 15 km', 'latitud' => -17.2585, 'longitud' => self::LNG_HOSPITAL]);
        $this->crearCampana($hospital, ['nombre' => 'Pasada', 'fecha' => Carbon::yesterday()->toDateString()]);
        $llena = $this->crearCampana($hospital, ['nombre' => 'Llena', 'cupos' => 1]);
        $otro = $this->crearDonante();
        Cita::create(['donante_id' => $otro->id, 'campana_id' => $llena->id, 'fecha_hora' => $llena->inicio(), 'estado' => 'confirmada']);

        Sanctum::actingAs($donante->usuario);

        $this->getJson('/api/donante/puntos-cercanos')
            ->assertOk()
            ->assertJsonPath('tiene_ubicacion', true)
            ->assertJsonCount(2, 'puntos')
            ->assertJsonPath('puntos.0.nombre', 'En el hospital')
            ->assertJsonPath('puntos.0.distancia_km', 0)
            ->assertJsonPath('puntos.1.nombre', 'A 4 km')
            ->assertJsonPath('puntos.1.cupos_disponibles', 10);
    }

    public function test_sin_ubicacion_se_muestran_los_puntos_sin_distancia(): void
    {
        $hospital = $this->crearHospital();
        $this->crearCampana($hospital, ['nombre' => 'A 15 km', 'latitud' => -17.2585, 'longitud' => self::LNG_HOSPITAL]);
        Sanctum::actingAs($this->crearDonante()->usuario);

        $this->getJson('/api/donante/puntos-cercanos')
            ->assertOk()
            ->assertJsonPath('tiene_ubicacion', false)
            ->assertJsonCount(1, 'puntos')
            ->assertJsonPath('puntos.0.distancia_km', null);
    }

    // ---------- Tipo de donación, quién atendió y certificado ----------

    public function test_el_hospital_registra_tipo_y_quien_atendio_y_el_historial_lo_muestra(): void
    {
        $hospital = $this->crearHospital();
        $donante = $this->crearDonante();
        $campana = $this->crearCampana($hospital, ['fecha' => Carbon::today()->toDateString(), 'hora_inicio' => '00:00:00', 'hora_fin' => '23:59:00']);
        $cita = Cita::create([
            'donante_id' => $donante->id,
            'campana_id' => $campana->id,
            'fecha_hora' => Carbon::now()->subMinutes(5),
            'estado' => 'asistio',
        ]);

        Sanctum::actingAs($hospital->usuario);
        $this->postJson("/api/hospital/citas/{$cita->id}/donacion", ['atendido_por' => 'Lic. Juan123'])
            ->assertStatus(422)->assertJsonValidationErrors('atendido_por');
        $this->postJson("/api/hospital/citas/{$cita->id}/donacion", ['tipo' => 'plaquetas', 'atendido_por' => 'Dra. Marcela Terán'])
            ->assertCreated();

        Sanctum::actingAs($donante->usuario);
        $this->getJson('/api/donante/historial')
            ->assertJsonPath('donaciones.0.tipo', 'plaquetas')
            ->assertJsonPath('donaciones.0.atendido_por', 'Dra. Marcela Terán');
    }

    public function test_si_el_hospital_no_envia_el_tipo_queda_sangre_total(): void
    {
        $donacion = $this->crearDonacion($this->crearDonante(), $this->crearHospital());

        $this->assertSame('sangre_total', $donacion->refresh()->tipo);
        $this->assertNull($donacion->atendido_por);
    }

    public function test_el_donante_descarga_el_certificado_de_su_donacion(): void
    {
        $donante = $this->crearDonante();
        $donacion = $this->crearDonacion($donante, $this->crearHospital(), ['atendido_por' => 'Dra. Marcela Terán']);
        Sanctum::actingAs($donante->usuario);

        $respuesta = $this->get("/api/donante/donaciones/{$donacion->id}/certificado");

        $respuesta->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $respuesta->getContent());
    }

    public function test_no_puede_descargar_certificados_ajenos_ni_de_donaciones_anuladas(): void
    {
        $hospital = $this->crearHospital();
        $donante = $this->crearDonante();
        $ajena = $this->crearDonacion($this->crearDonante(), $hospital);
        $anulada = $this->crearDonacion($donante, $hospital, ['estado' => 'anulada']);
        Sanctum::actingAs($donante->usuario);

        $this->getJson("/api/donante/donaciones/{$ajena->id}/certificado")->assertNotFound();
        $this->getJson("/api/donante/donaciones/{$anulada->id}/certificado")->assertNotFound();
    }

    // ---------- Número de turno ----------

    public function test_mis_citas_trae_el_numero_de_turno(): void
    {
        $hospital = $this->crearHospital();
        $campana = $this->crearCampana($hospital);
        $inicio = $campana->inicio();

        $primero = $this->crearDonante();
        $cancelado = $this->crearDonante();
        $yo = $this->crearDonante();
        Cita::create(['donante_id' => $primero->id, 'campana_id' => $campana->id, 'fecha_hora' => $inicio, 'estado' => 'confirmada']);
        Cita::create(['donante_id' => $cancelado->id, 'campana_id' => $campana->id, 'fecha_hora' => $inicio->addMinutes(30), 'estado' => 'cancelada']);
        Cita::create(['donante_id' => $yo->id, 'campana_id' => $campana->id, 'fecha_hora' => $inicio->addHour(), 'estado' => 'confirmada']);

        Sanctum::actingAs($yo->usuario);

        // La cita cancelada no ocupa turno: soy el turno 2
        $this->getJson('/api/donante/citas')->assertOk()->assertJsonPath('citas.0.turno', 2);
    }
}
