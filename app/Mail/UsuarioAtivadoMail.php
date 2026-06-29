<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UsuarioAtivadoMail extends Mailable implements ShouldQueue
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
            subject: 'Sua conta foi ativada!',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.usuario.ativado',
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
