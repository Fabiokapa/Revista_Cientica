<?php

namespace App\Notifications;

use App\Models\Autor;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NovoAutorRegistrado extends Notification
{
    use Queueable;

    public function __construct(public Autor $autor) {}

    /**
     * Onde será enviada a notificação
     */
    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    /**
     * Notificação no sistema (database)
     */
    public function toDatabase($notifiable)
    {
        return [
            'titulo' => 'Novo autor registrado',
            'mensagem' => "O autor {$this->autor->nome} acabou de se registrar.",
            'autor_id' => $this->autor->id,
            'email' => $this->autor->email,
        ];
    }

    /**
     * Email para o admin
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Novo Autor Registrado')
            ->greeting('Olá, Administrador')
            ->line('Um novo autor foi registrado no sistema.')
            ->line('Nome: ' . $this->autor->nome)
            ->line('Email: ' . $this->autor->email)
            ->line('Instituição: ' . $this->autor->instituicao)
            ->action('Ver Autor', url('/admin/autores/' . $this->autor->id))
            ->line('Obrigado.');
    }
}
