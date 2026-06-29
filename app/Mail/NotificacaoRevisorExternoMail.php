<?php

namespace App\Mail;

use App\Models\Artigo;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificacaoRevisorExternoMail extends Mailable
{
    use SerializesModels;

    public function __construct(
        public Artigo $artigo,
        public User $revisor,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Vanguarda Académica] Convite para revisão científica externa',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.notificacao_revisor_externo',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
