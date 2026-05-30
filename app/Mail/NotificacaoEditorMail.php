<?php

namespace App\Mail;

use App\Models\Artigo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificacaoEditorMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public  $artigo;

    public function __construct(Artigo $artigo)
    {
        $this->artigo = $artigo;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Vanguarda Académica',
        );
    }

    public function build()
    {
        return $this->subject('Vanguarda Acadêmica - Novo Artigo Atribuído')
            ->view('emails.notificacao_editor') 
            ->with([
                'editor_nome' => $this->artigo->editor->name ?? 'Editor',
                'titulo'      => $this->artigo->titulo,
                'autor'       => $this->artigo->autor,
                'resumo'      => $this->artigo->resumo,
                'link'        => route('artigos.show', $this->artigo->id), 
            ]);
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
