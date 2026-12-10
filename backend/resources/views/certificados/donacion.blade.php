{{-- Módulo 2: Donantes (Maya) — Certificado de donación (se convierte en PDF con dompdf) --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Certificado de donación</title>
    <style>
        @page { margin: 0; }
        body { margin: 0; font-family: "DejaVu Sans", sans-serif; color: #1e2230; }
        .marco { margin: 22px; padding: 26px 34px; border: 3px solid #e11d48; border-radius: 14px; height: 470px; }
        .marca { color: #e11d48; font-weight: bold; font-size: 20px; }
        .ciudad { color: #6b7280; font-size: 11px; }
        h1 { margin: 26px 0 6px; font-size: 26px; letter-spacing: 1px; }
        .texto { font-size: 13px; line-height: 1.7; color: #3b4152; }
        .nombre { font-size: 22px; font-weight: bold; color: #b3122e; }
        table.datos { margin-top: 18px; width: 100%; border-collapse: collapse; font-size: 12px; }
        table.datos td { padding: 6px 10px; border-bottom: 1px solid #edeef1; }
        table.datos td.etiqueta { color: #6b7280; width: 32%; }
        .pie { margin-top: 26px; font-size: 10px; color: #6b7280; }
        .grupo { display: inline-block; background: #e11d48; color: #fff; font-weight: bold; padding: 4px 10px; border-radius: 8px; }
    </style>
</head>
<body>
<div class="marco">
    <div class="marca">DonaVida</div>
    <div class="ciudad">Red de donantes de sangre · Cochabamba</div>

    <h1>CERTIFICADO DE DONACIÓN</h1>
    <div class="texto">
        Se certifica que
        <div class="nombre">{{ $donante->usuario->nombre }} {{ $donante->apellidos }}</div>
        con carnet de identidad N.º {{ $donante->ci }}, realizó una donación voluntaria de sangre.
        ¡Gracias por ayudar a salvar vidas!
    </div>

    <table class="datos">
        <tr>
            <td class="etiqueta">Fecha</td>
            <td>{{ $fecha->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td class="etiqueta">Hospital</td>
            <td>{{ $hospital ?? '—' }}{{ $origen ? ' · '.$origen : '' }}</td>
        </tr>
        <tr>
            <td class="etiqueta">Tipo de donación</td>
            <td>{{ $donacion->tipo === 'plaquetas' ? 'Plaquetas' : 'Sangre total' }} · {{ $donacion->volumen_ml }} ml</td>
        </tr>
        <tr>
            <td class="etiqueta">Grupo sanguíneo</td>
            <td><span class="grupo">{{ $donante->tipoSangre->codigo }}</span></td>
        </tr>
        <tr>
            <td class="etiqueta">Atendió</td>
            <td>{{ $donacion->atendido_por ?? '—' }}</td>
        </tr>
    </table>

    <div class="pie">
        Certificado N.º {{ str_pad((string) $donacion->id, 6, '0', STR_PAD_LEFT) }} · Generado por DonaVida el {{ now('America/La_Paz')->format('d/m/Y') }}
    </div>
</div>
</body>
</html>
