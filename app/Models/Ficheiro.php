<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ficheiro extends Model
{
    protected $table = 'ficheiros';

    protected $fillable = ['artigo_id', 'tipo', 'caminho_arquivo'];

    public function artigo()
    {
        return $this->belongsTo(Artigo::class);
    }
}
