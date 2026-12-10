<?php

namespace App\Mail;

use App\Models\Solicitud;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Módulo 2: Donantes (Maya)
 * Correo para los donantes que activaron "Avisos por correo" cuando un hospital
 * publica una solicitud compatible con su sangre. Va a la cola, igual que ConfirmacionCita.
 */
class AvisoSolicitudUrgente extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public Solicitud $solicitud, public string $nombreDonante) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Un hospital necesita tu sangre — DonaVida');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.aviso-solicitud');
    }
}
