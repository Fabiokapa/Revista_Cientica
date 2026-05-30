<?php

namespace App\Policies;

use App\Models\Artigo;
use App\Models\Avaliacao;
use App\Models\User;

class AvaliacaoPolicy
{
    /**
     * Só permite criar avaliação a quem foi atribuído como revisor interno deste artigo
     * (via pivot artigo_revisor). Editor-chefe pode actuar em nome do revisor se necessário.
     */
    public function create(User $user, Artigo $artigo): bool
    {
        if ($user->tipo === 'editor_chefe') {
            return true;
        }

        return $artigo->revisoresInternos()
            ->where('users.id', $user->id)
            ->exists();
    }

    public function update(User $user, Avaliacao $avaliacao): bool
    {
        return $avaliacao->revisor_id === $user->id
            || $user->tipo === 'editor_chefe';
    }
}
