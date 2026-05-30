<?php

namespace App\Mail;

use App\Models\Artigo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificacaoEditorChefeMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public  $artigo;

    public function __construct(Artigo $artigo)
    {
        $this->artigo = $artigo;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Novo artigo submetido'
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.notificacao_editor_chefe',
            with: [
                'artigo' => $this->artigo,
                'titulo' => $this->artigo->titulo,
                'autor'  => $this->artigo->autor_nome,
                'resumo' => $this->artigo->resumo,
                'link'   => route('artigos.show', $this->artigo->id),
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
