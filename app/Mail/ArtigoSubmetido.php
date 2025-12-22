<?php

namespace App\Mail;

use App\Models\Artigo;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ArtigoSubmetido extends Mailable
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
