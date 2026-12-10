<?php

use Illuminate\Foundation\Inspiring;
use App\Services\RecordatoriosDonantes;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;
use Minishlink\WebPush\VAPID;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Módulo 1 (Mayerli): crea las claves VAPID para las notificaciones push.
// Se ejecuta una sola vez por servidor y las dos líneas se copian al .env.
Artisan::command('donavida:claves-push', function () {
    $claves = VAPID::createVapidKeys();
    $this->info('Copia estas líneas en el archivo .env del backend:');
    $this->line('VAPID_PUBLIC_KEY='.$claves['publicKey']);
    $this->line('VAPID_PRIVATE_KEY='.$claves['privateKey']);
})->purpose('Crear las claves para las notificaciones push');

// Módulo 1 (Mayerli): avisos automáticos. Para que corran solos hay que dejar
// encendido `php artisan schedule:work` (en el servidor: una tarea cron cada minuto).
Artisan::command('donavida:recordar-citas', function (RecordatoriosDonantes $recordatorios) {
    $this->info('Recordatorios de cita enviados: '.$recordatorios->recordarCitas());
})->purpose('Avisar a los donantes que su cita es en las próximas 2 horas');

Artisan::command('donavida:avisar-puede-donar', function (RecordatoriosDonantes $recordatorios) {
    $this->info('Avisos "ya puedes donar" enviados: '.$recordatorios->avisarQuePuedenDonar());
})->purpose('Avisar a los donantes que ya cumplieron los 3 meses desde su última donación');

// En el hosting se ejecuta en cada despliegue: solo carga los datos la primera vez
// (roles, tipos de sangre y cuentas de prueba), así nunca se duplican ni se borran.
Artisan::command('donavida:preparar-base', function () {
    if (DB::table('roles')->exists()) {
        $this->info('La base ya tiene datos: no se carga nada.');

        return;
    }
    $this->call('db:seed', ['--force' => true]);
    $this->info('Datos iniciales cargados.');
})->purpose('Cargar los datos iniciales solo si la base está vacía');

Schedule::command('donavida:recordar-citas')->everyFiveMinutes()->withoutOverlapping();
// A las 9 de la mañana de Bolivia, para no despertar a nadie
Schedule::command('donavida:avisar-puede-donar')->dailyAt('09:00')->timezone('America/La_Paz')->withoutOverlapping();
