<?php

namespace App\Mail;

use App\Models\Artigo;
use App\Models\Avaliacao;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AvaliacaoAprovadaMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Avaliacao $avaliacao, public Artigo $artigo) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Vanguarda académica] Notificação de avaliação aprovada',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.avaliacoes.aprovada',
            with: [
                'avaliacao' => $this->avaliacao,
                'artigo'    => $this->artigo,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
