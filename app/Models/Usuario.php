<?php

namespace App\Models;

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';

    protected $fillable = ['nome', 'email', 'senha', 'papel'];

    protected $hidden = ['senha'];

    public function artigos()
    {
        return $this->belongsToMany(Artigo::class, 'artigo_usuario')
            ->withPivot('funcao')->withTimestamps();
    }

    public function revisoes()
    {
        return $this->hasMany(Revisao::class, 'revisor_id');
    }

    public function mensagens()
    {
        return $this->hasMany(Mensagem::class);
    }
}
