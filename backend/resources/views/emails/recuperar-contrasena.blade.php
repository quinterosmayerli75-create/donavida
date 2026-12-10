<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Crea una contraseña nueva</title></head>
<body style="font-family:Arial,sans-serif;color:#1f2937">
    <h1 style="color:#e11d48">Crea una contraseña nueva</h1>
    <p>Hola {{ $nombre }}, recibimos un pedido para cambiar la contraseña de tu cuenta de DonaVida.</p>
    <p>
        <a href="{{ $enlace }}" style="display:inline-block;background:#e11d48;color:#ffffff;padding:12px 22px;border-radius:999px;text-decoration:none;font-weight:bold">
            Crear contraseña nueva
        </a>
    </p>
    <p>El enlace sirve una sola vez y vence en 60 minutos.</p>
    <p style="color:#6b7280;font-size:12px">Si no fuiste tú, ignora este correo: tu contraseña sigue igual.</p>
</body>
</html>
