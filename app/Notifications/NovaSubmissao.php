<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Artigo;

class NovaSubmissao extends Notification
{
    use Queueable;

    protected $artigo;

    public function __construct(Artigo $artigo)
    {
        $this->artigo = $artigo;
    }

    public function via(object $notifiable): array
    {
        return ['database']; // email e banco de dados
    }

    public function toArray(object $notifiable): array
    {
        return [
            'titulo' => $this->artigo->titulo,
            'autor' => $this->artigo->autor_nome,
            'link'   => route('artigos.show', $this->artigo->id), // 
        ];
    }
}
