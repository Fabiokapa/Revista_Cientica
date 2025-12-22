<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class NovaNotificacao extends Notification
{
    use Queueable;

    public $titulo;
    public $mensagem;
    public $link;

    public function __construct($titulo, $mensagem, $link)
    {
        $this->titulo = $titulo;
        $this->mensagem = $mensagem;
        $this->link = $link;
    }

    public function via($notifiable)
    {
        return ['database']; // Armazena no banco
    }

    public function toDatabase($notifiable)
    {
        return [
            'titulo' => $this->titulo,
            'mensagem' => $this->mensagem,
            'link' => $this->link,
        ];
    }
}
