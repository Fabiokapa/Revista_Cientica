<?php

namespace App\Models;

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PalavraChave extends Model
{
    protected $table = 'palavras_chave';

    protected $fillable = ['palavra'];

    public function artigos()
    {
        return $this->belongsToMany(Artigo::class, 'artigo_palavra', 'palavra_chave_id', 'artigo_id');
    }
}
