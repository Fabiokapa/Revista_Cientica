<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coautor extends Model
{
    use HasFactory;

    protected $table = 'coautores';

    protected $fillable = [
        'artigo_id',
        'nome',
        'email',
        'orcid',
        'instituicao',
        'ordem',
        'autor_correspondente',
    ];

    protected $casts = [
        'ordem'                => 'integer',
        'autor_correspondente' => 'boolean',
    ];

    public function artigo()
    {
        return $this->belongsTo(Artigo::class);
    }
}
