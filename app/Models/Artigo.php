<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Artigo extends Model
{
    use HasFactory;

    protected $table = 'artigos';
    protected $fillable = [
        'autor_id',
        'edicao_id',
        'revisor_id',
        'titulo',
        'resumo',
        'palavras',
        'keywords',
        'area',
        'autor_nome',
        'autor_email',
        'coautores',
        'manuscrito',
        'carta',
        'outros',
        'originalidade',
        'data_submissao',
        'data_publicacao',
        'status',
        'editor_id',
        'introducao',
        'metodos',
        'resultados',
        'discussao',
        'consideracoes_finais',
        'agradecimentos',
        'referencias',
    ];

    public function edicao()
    {
        return $this->belongsTo(Edicao::class);
    }

    public function autor()
    {
        return $this->belongsTo(Autor::class, 'autor_id');
    }

    public function revisor()
    {
        return $this->belongsTo(User::class, 'revisor_id');
    }

    public function avaliacoes()
    {
        return $this->hasMany(Avaliacao::class);
    }

    
    public function editor()
    {
        return $this->belongsTo(User::class, 'editor_id');
    }
        
}
