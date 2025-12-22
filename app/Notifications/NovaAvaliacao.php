<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Avaliacao;
use App\Models\Artigo;

class NovaAvaliacao extends Notification
{
    use Queueable;

    protected $avaliacao;
    protected $artigo;

    public function __construct(Avaliacao $avaliacao, Artigo $artigo)
    {
        $this->avaliacao = $avaliacao;
        $this->artigo = $artigo;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database']; // Envia por e-mail e salva no banco
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nova Avaliação Recebida')
            ->line("O artigo '{$this->artigo->titulo}' recebeu uma nova avaliação.")
            ->line("Veredito: {$this->avaliacao->veredito}")
            ->line("Nota final: {$this->avaliacao->nota_final}")
            ->action('Ver Artigo', url('/artigos/' . $this->artigo->id));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'titulo' => $this->artigo->titulo,
            'veredito' => $this->avaliacao->veredito,
            'nota_final' => $this->avaliacao->nota_final,
            'link' => url('/artigos/' . $this->artigo->id),
        ];
    }
}
