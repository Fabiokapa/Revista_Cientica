<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Lang;

class AutorPasswordResetNotification extends Notification
{
    public function __construct(
        public readonly string $token,
        public readonly int $expiry = 60,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = url(route('autor.password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('Recuperação de senha — Vanguarda Académica')
            ->view('emails.autor.reset-password', [
                'autor'  => $notifiable,
                'url'    => $url,
                'expiry' => $this->expiry,
            ]);
    }
}
