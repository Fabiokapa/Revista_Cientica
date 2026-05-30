<?php

namespace App\Policies;

use App\Models\Artigo;
use App\Models\Autor;
use App\Models\User;

class ArtigoPolicy
{
    public function view(Autor|User $user, Artigo $artigo): bool
    {
        if ($user instanceof Autor) {
            return $artigo->autor_id === $user->id;
        }

        return in_array($user->tipo, ['editor', 'editor_chefe', 'revisor', 'revisor_externo', 'equipa_tecnica'], true);
    }

    public function update(Autor|User $user, Artigo $artigo): bool
    {
        if ($user instanceof Autor) {
            return $artigo->autor_id === $user->id
                && in_array($artigo->status, ['submetido', 'revisão'], true);
        }

        return in_array($user->tipo, ['editor', 'editor_chefe'], true);
    }

    public function delete(Autor|User $user, Artigo $artigo): bool
    {
        if ($user instanceof Autor) {
            return $artigo->autor_id === $user->id && $artigo->status === 'submetido';
        }

        return $user->tipo === 'editor_chefe';
    }

    public function atribuirRevisor(User $user, Artigo $artigo): bool
    {
        return in_array($user->tipo, ['editor', 'editor_chefe'], true);
    }

    public function atribuirEditor(User $user, Artigo $artigo): bool
    {
        return $user->tipo === 'editor_chefe';
    }

    public function finalizar(User $user, Artigo $artigo): bool
    {
        return in_array($user->tipo, ['editor', 'editor_chefe'], true);
    }
}
