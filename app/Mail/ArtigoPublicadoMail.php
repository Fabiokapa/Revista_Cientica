<?php

namespace App\Mail;

use App\Models\Artigo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ArtigoPublicadoMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Artigo $artigo) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Vanguarda Académica] O seu artigo foi publicado',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.artigos.publicado',
            with: [
                'nomeAutor'    => $this->artigo->autor_nome,
                'tituloArtigo' => $this->artigo->titulo,
                'artigo'       => $this->artigo,
            ],
        );
    }
}
