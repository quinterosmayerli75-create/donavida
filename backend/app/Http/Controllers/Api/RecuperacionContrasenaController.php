<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\RecuperarContrasena;
use App\Models\Usuario;
use App\Support\Reglas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;

/**
 * Módulo 1 (Mayerli): "Olvidé mi contraseña".
 * 1. El usuario escribe su correo y le llega un enlace (válido 60 minutos, se usa una sola vez).
 * 2. En el enlace elige una contraseña nueva y se cierran todas sus sesiones abiertas.
 *
 * @group Autenticación
 */
class RecuperacionContrasenaController extends Controller
{
    /**
     * POST /api/contrasena/olvide
     *
     * @unauthenticated
     */
    public function enviarEnlace(Request $request): JsonResponse
    {
        $datos = $request->validate(['email' => ['required', 'email', 'max:150']]);
        $usuario = Usuario::where('email', $datos['email'])->first();

        // Las cuentas desactivadas no pueden recuperar el acceso: lo decide el administrador
        if ($usuario !== null && $usuario->estado !== 'inactivo') {
            $tokens = Password::broker()->getRepository();

            // Como máximo un correo por minuto para la misma cuenta (evita llenar su bandeja)
            if (! $tokens->recentlyCreatedToken($usuario)) {
                $token = $tokens->create($usuario);
                $enlace = rtrim(config('app.frontend_url'), '/').'/restablecer-contrasena?'.http_build_query([
                    'token' => $token,
                    'email' => $usuario->email,
                ]);
                Mail::to($usuario->email)->queue(new RecuperarContrasena($usuario->nombre, $enlace));
            }
        }

        // Siempre la misma respuesta: así nadie puede averiguar qué correos están registrados
        return response()->json([
            'mensaje' => 'Si el correo está registrado, te enviamos un enlace para crear una contraseña nueva. Revisa tu bandeja de entrada.',
        ]);
    }

    /**
     * POST /api/contrasena/restablecer
     *
     * @unauthenticated
     */
    public function restablecer(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => Reglas::password(),
        ], Reglas::mensajes());

        $resultado = Password::broker()->reset($datos, function (Usuario $usuario, string $clave) {
            // El modelo cifra la contraseña automáticamente
            $usuario->password = $clave;
            $usuario->save();
            // Se cierran todas las sesiones: si alguien más tenía acceso, lo pierde
            $usuario->tokens()->delete();
        });

        if ($resultado !== Password::PASSWORD_RESET) {
            return response()->json([
                'mensaje' => 'El enlace no es válido o ya venció. Pide uno nuevo desde "Olvidé mi contraseña".',
            ], 422);
        }

        return response()->json(['mensaje' => 'Listo, tu contraseña fue cambiada. Ya puedes iniciar sesión.']);
    }
}
