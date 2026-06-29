<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('[Vanguarda Académica] Redefinição de palavra-passe')
            ->view('emails.reset_password', [
                'user'      => $notifiable,
                'url'       => $url,
                'expiresIn' => config('auth.passwords.users.expire', 60),
            ]);
    }
}
