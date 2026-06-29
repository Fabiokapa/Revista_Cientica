<?php

namespace App\Mail;

use App\Models\Artigo;
use App\Models\AvaliacaoRevisorExterno;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AvaliacaoExternaConcluídaMail extends Mailable
{
    use SerializesModels;

    public function __construct(
        public Artigo $artigo,
        public AvaliacaoRevisorExterno $avaliacao,
        public User $revisor,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Vanguarda Académica] Avaliação externa concluída — ' . $this->artigo->titulo,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.avaliacao_externa_concluida',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
