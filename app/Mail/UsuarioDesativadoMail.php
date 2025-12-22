<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UsuarioDesativadoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $autor;

    public function __construct($autor)
    {
        $this->autor = $autor;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Sua conta foi desativada',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.usuario.desativado',
            with: [
                'usuario' => $this->autor,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
