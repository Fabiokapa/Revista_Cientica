<?php

namespace App\Enums;

enum StatusArtigo: string
{
    case Submetido  = 'submetido';
    case Revisao    = 'revisão';
    case Aprovado   = 'aprovado';
    case Editado    = 'editado';
    case Aceito     = 'Aceito';
    case Rejeitado  = 'Rejeitado';
    case Publicado  = 'Publicado';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Estados em que o autor pode resubmeter uma versão revista.
     */
    public function permiteResubmissao(): bool
    {
        return $this === self::Revisao;
    }

    /**
     * Estados terminais (não podem ser alterados).
     */
    public function eTerminal(): bool
    {
        return in_array($this, [self::Publicado, self::Rejeitado], true);
    }
}
