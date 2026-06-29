<?php

namespace App\Notifications;

use App\Models\Artigo;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RevisorAtribuido extends Notification
{
    use Queueable;

    protected $artigo;

    public function __construct(Artigo $artigo)
    {
        $this->artigo = $artigo;
    }

    public function via(object $notifiable): array
    {
        return ['database'];  //salva no banco
    }

    public function toArray(object $notifiable): array
    {
        return [
            'titulo'   => 'Artigo atribuído para revisão',
            'mensagem' => "Foi-lhe atribuído o artigo \"{$this->artigo->titulo}\" para revisão.",
            'link'     => route('artigos.show', $this->artigo->id),
        ];
    }
}
