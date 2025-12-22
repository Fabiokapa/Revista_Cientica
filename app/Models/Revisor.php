<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Revisor extends Model
{
    use HasFactory;

    protected $table = 'revisores';
    protected $fillable = [
        'nome',
        'email',
        'especialidade',
        //'afiliacao',
    ];

    public function avaliacoes()
    {
        return $this->hasMany(Avaliacao::class);
    }
}
