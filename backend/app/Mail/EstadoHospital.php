<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Módulo 1 (Mayerli): avisa al hospital por correo cuando el administrador
 * valida su cuenta (ya puede entrar) o la desactiva.
 */
class EstadoHospital extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    /** Dirección de la página para iniciar sesión (botón del correo) */
    public string $enlace;

    public function __construct(public string $hospital, public bool $validado)
    {
        $this->enlace = rtrim(config('app.frontend_url'), '/').'/login';
        // Si se envía dentro de una transacción, se espera a que se guarde el cambio
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->validado
            ? 'Tu hospital fue validado — DonaVida'
            : 'Tu hospital fue desactivado — DonaVida');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.estado-hospital');
    }
}
