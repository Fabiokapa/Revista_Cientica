<?php

namespace App\Mail;

use App\Models\Artigo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ArtigoAprovadoMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Artigo $artigo) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Vanguarda Académica] O seu artigo foi aceite',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.artigos.aprovado',
            with: [
                'nomeAutor'    => $this->artigo->autor_nome,
                'tituloArtigo' => $this->artigo->titulo,
                'artigo'       => $this->artigo,
            ],
        );
    }
}
