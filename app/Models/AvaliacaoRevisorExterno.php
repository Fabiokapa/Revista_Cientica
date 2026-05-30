<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AvaliacaoRevisorExterno extends Model
{
    use HasFactory;

    protected $table = 'avaliacao_revisor_externo';

    protected $fillable = [
        'artigo_id',
        'revisor_externo_id',
        'comentario',
        'criterio_originalidade',
        'criterio_relevancia',
        'criterio_clareza',
        'status',
        'nota_final',
        'current',
    ];

    protected $casts = [
        'criterio_originalidade' => 'integer',
        'criterio_relevancia'    => 'integer',
        'criterio_clareza'       => 'integer',
        'nota_final'             => 'decimal:2',
        'current'                => 'boolean',
    ];

    public function scopeCurrent($query)
    {
        return $query->where('current', true);
    }

    /**
     * Relação com o artigo avaliado
     */
    public function artigo()
    {
        return $this->belongsTo(Artigo::class, 'artigo_id');
    }

    /**
     * Relação com o revisor externo (usuário)
     */
    public function revisorExterno()
    {
        return $this->belongsTo(User::class, 'revisor_externo_id');
    }
}
