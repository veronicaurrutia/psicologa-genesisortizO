<?php

namespace App\Mail;

use App\Models\Correo;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class CorreoGuardado extends Mailable
{
    public function __construct(public Correo $correo) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->correo->asunto,
            replyTo: $this->correo->tipo === 'respuesta' ? [new Address(config('agenda.correo'))] : [],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'correos.texto', with: ['cuerpo' => $this->correo->cuerpo]);
    }
}
