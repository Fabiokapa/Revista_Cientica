<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Avaliacao extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'avaliacoes';
    protected $fillable = [
        'artigo_id',
        'revisor_id',
        'veredito_revisor',
        'veredito_editor',
        'criterio_originalidade',
        'criterio_relevancia',
        'criterio_clareza',
        'nota_final',
        'comentarios',
        'data_avaliacao',
        'status',
        'current',
    ];

    protected $casts = [
        'current'        => 'boolean',
        'data_avaliacao' => 'date',
    ];

    public function artigo()
    {
        return $this->belongsTo(Artigo::class);
    }

    public function revisor()
    {
        return $this->belongsTo(User::class, 'revisor_id');
    }

    public function scopeCurrent($query)
    {
        return $query->where('current', true);
    }
}
