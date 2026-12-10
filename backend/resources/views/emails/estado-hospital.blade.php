<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>{{ $validado ? 'Tu hospital fue validado' : 'Tu hospital fue desactivado' }}</title></head>
<body style="font-family:Arial,sans-serif;color:#1f2937">
@if ($validado)
    <h1 style="color:#e11d48">Tu hospital fue validado</h1>
    <p>Hola, el equipo de DonaVida revisó y aprobó la cuenta de <strong>{{ $hospital }}</strong>.</p>
    <p>Desde ahora puedes publicar solicitudes de sangre y campañas de donación, y avisar al instante a los donantes compatibles.</p>
    <p>
        <a href="{{ $enlace }}" style="display:inline-block;background:#e11d48;color:#ffffff;padding:12px 22px;border-radius:999px;text-decoration:none;font-weight:bold">
            Entrar a DonaVida
        </a>
    </p>
@else
    <h1 style="color:#e11d48">Tu hospital fue desactivado</h1>
    <p>Hola, la cuenta de <strong>{{ $hospital }}</strong> en DonaVida fue desactivada por el administrador.</p>
    <p>Mientras siga así no podrás iniciar sesión ni publicar solicitudes o campañas. Tus datos no se borraron.</p>
    <p>Si crees que es un error, comunícate con el administrador de DonaVida.</p>
@endif
    <p style="color:#6b7280;font-size:12px">Este correo se envió automáticamente; no hace falta responderlo.</p>
</body>
</html>
