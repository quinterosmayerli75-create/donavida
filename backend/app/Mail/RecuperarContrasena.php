<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Módulo 1 (Mayerli): correo con el enlace para crear una contraseña nueva.
 */
class RecuperarContrasena extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public string $nombre, public string $enlace) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Crea una contraseña nueva — DonaVida');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.recuperar-contrasena');
    }
}
