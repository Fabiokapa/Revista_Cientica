<?php

namespace App\Mail;

use App\Models\Artigo;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificacaoRevisorMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Artigo $artigo,
        public ?User $revisor = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Vanguarda Académica] Novo artigo atribuído para revisão',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.notificacao_revisor',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
