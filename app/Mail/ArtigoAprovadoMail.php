<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificacaoUsuarioAtivoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $nomeAutor;
    public $tituloArtigo;

    /**
     * Create a new message instance.
     */
    public function __construct($nomeAutor, $tituloArtigo)
    {
        $this->nomeAutor = $nomeAutor;
        $this->tituloArtigo = $tituloArtigo;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Parabéns! Seu artigo foi aprovado'
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.artigos.aprovado',
            with: [
                'nomeAutor' => $this->nomeAutor,
                'tituloArtigo' => $this->tituloArtigo,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
