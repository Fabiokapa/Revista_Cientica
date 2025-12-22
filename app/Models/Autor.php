<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Autor extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'autors';

    protected $fillable = [
        'nome',
        'email',
        'password',
        'telefone',
        'instituicao',
        'pais',
        'cidade',
        'orcid',
        'curriculo',
        'area',
        'conflito',
        'foto_perfil',
        'ativo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'conflito' => 'boolean',
        'termos' => 'boolean',
    ];

    public function artigos()
    {
        return $this->hasMany(Artigo::class, 'autor_id');
    }
}
