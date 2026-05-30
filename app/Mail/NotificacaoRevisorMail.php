<?php

namespace App\Mail;

use App\Models\Artigo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificacaoRevisorMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $artigo;

    public function __construct(Artigo $artigo)
    {
        $this->artigo = $artigo;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Vanguarda académica] Notificação de artigo para revisão',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.notificacao_revisor',
        );
    }
} 