<?php

use App\Http\Middleware\TareasEnPeticiones;
use App\Http\Middleware\VerificarRol;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // En el hosting (Railway) la app está detrás de un proxy que atiende el HTTPS:
        // confiar en él hace que Laravel sepa que la dirección real es https.
        $middleware->trustProxies(at: '*');

        // Hosting sin servicio "tareas": los recordatorios se revisan al terminar cada petición
        // de la API (solo si TAREAS_EN_PETICIONES=true; ver app/Http/Middleware/TareasEnPeticiones.php)
        $middleware->api(append: [
            TareasEnPeticiones::class,
        ]);

        // Alias para proteger rutas por rol: ->middleware('rol:administrador')
        $middleware->alias([
            'rol' => VerificarRol::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
