<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NovoUsuarioMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly User $usuario,
        public readonly string $passwordPlain,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bem-vindo à Vanguarda Académica — Conta criada',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.usuario.novo_usuario',
            with: [
                'usuario'       => $this->usuario,
                'passwordPlain' => $this->passwordPlain,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
