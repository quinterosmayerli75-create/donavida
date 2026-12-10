<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Solicitud de donación</title></head>
<body>
    <h1>Un hospital necesita tu sangre</h1>
    <p>Hola {{ $nombreDonante }}, {{ $solicitud->hospital->razon_social }} publicó una solicitud compatible con tu grupo sanguíneo.</p>
    <p>Grupo solicitado: {{ $solicitud->tipoSangre->codigo }} · Unidades: {{ $solicitud->unidades_requeridas }}.</p>
    <p>Puedes agendar hasta el {{ $solicitud->fecha_limite->copy()->setTimezone('America/La_Paz')->format('d/m/Y H:i') }} (hora de Bolivia).</p>
    <p>Entra a DonaVida, ve a "Solicitudes" y pulsa "Aceptar" para elegir tu horario.</p>
    <p style="color:#6b7280;font-size:12px">Recibes este correo porque activaste "Avisos por correo" en tu perfil. Puedes desactivarlo cuando quieras.</p>
</body>
</html>
