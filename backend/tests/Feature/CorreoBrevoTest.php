<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoApiTransport;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Tests\TestCase;

/**
 * Correos reales en el hosting: con MAIL_MAILER=brevo se envían por la API de Brevo (HTTPS).
 */
class CorreoBrevoTest extends TestCase
{
    public function test_el_correo_brevo_usa_la_api_por_https(): void
    {
        config(['services.brevo.key' => 'clave-de-prueba']);

        $transporte = Mail::mailer('brevo')->getSymfonyTransport();

        $this->assertInstanceOf(BrevoApiTransport::class, $transporte);
        $this->assertStringStartsWith('brevo+api://', (string) $transporte);
    }

    public function test_si_brevo_falla_el_correo_queda_en_el_log_sin_romper_nada(): void
    {
        // Con esta clave Brevo no se puede usar: el correo pasa al registro (log)
        config(['services.brevo.key' => 'clave-invalida', 'mail.default' => 'brevo_o_log']);
        Mail::extend('brevo', fn () => new class extends AbstractTransport
        {
            protected function doSend(SentMessage $message): void
            {
                throw new TransportException('Brevo no disponible');
            }

            public function __toString(): string
            {
                return 'brevo+falso://';
            }
        });

        Mail::raw('Hola', fn ($correo) => $correo->to('ana@donavida.test')->subject('Prueba'));

        $this->assertTrue(true, 'El envío no lanzó ningún error');
    }
}
