<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Avaliacao extends Model
{
    use HasFactory;

    protected $table = 'avaliacoes';
    protected $fillable = [
        'artigo_id',
        'revisor_id',
        'veredito_revisor',
        'veredito_editor',
        'originalidade',
        'relevancia',
        'clareza',
        'metodologia',
        'criterio_originalidade',
        'criterio_relevancia',
        'criterio_clareza',
        'nota_final',
        'comentarios',
        'data_avaliacao',
        'status',
    ];

    public function artigo()
    {
        return $this->belongsTo(Artigo::class);
    }

    public function revisor()
    {
        return $this->belongsTo(Revisor::class);
    }
}
