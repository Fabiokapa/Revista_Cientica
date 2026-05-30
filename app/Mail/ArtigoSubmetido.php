<?php

namespace App\Mail;

use App\Models\Artigo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ArtigoSubmetido extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $artigo;

    public function __construct(Artigo $artigo)
    {
        $this->artigo = $artigo;
    }

    public function build()
    {
        return $this->subject('Confirmação de Submissão de Artigo')
            ->view('emails.artigo_submetido');
    }
}
