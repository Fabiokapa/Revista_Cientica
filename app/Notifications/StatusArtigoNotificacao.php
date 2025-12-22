<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Artigo;

class StatusArtigoNotificacao extends Notification
{
    use Queueable;

    protected $artigo;
    protected $status;

    public function __construct(Artigo $artigo, string $status)
    {
        $this->artigo = $artigo;
        $this->status = $status;
    }

    public function via(object $notifiable): array
    {
        return ['database']; // Apenas no banco
    }

    public function toArray(object $notifiable): array
    {
        return [
            'titulo' => $this->artigo->titulo,
            'status' => $this->status,
            'mensagem' => $this->status === 'aprovado'
                ? "Seu artigo '{$this->artigo->titulo}' foi aprovado."
                : "Seu artigo '{$this->artigo->titulo}' foi rejeitado.",
            'link' => url('/artigos/' . $this->artigo->id),
        ];
    }
}
