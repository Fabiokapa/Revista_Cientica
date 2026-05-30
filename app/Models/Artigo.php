<?php

namespace App\Models;

use App\Enums\StatusArtigo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Artigo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'artigos';

    protected $fillable = [
        'autor_id',
        'edicao_id',
        'revisor_id',
        'revisor_externo_id',
        'titulo',
        'resumo',
        'palavras',
        'keywords',
        'area',
        'autor_nome',
        'autor_email',
        'manuscrito',
        'artigo_revisado',
        'carta',
        'outros',
        'originalidade',
        'data_submissao',
        'data_publicacao',
        'status',
        'editor_id',
        'introducao',
        'parecer_editor',
        'acessos',
        'downloads',
        'citacoes',
    ];

    protected $casts = [
        'outros'          => 'array',
        'originalidade'   => 'boolean',
        'data_submissao'  => 'date',
        'data_publicacao' => 'date',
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

    public function revisorExterno()
    {
        return $this->belongsTo(User::class, 'revisor_externo_id');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'editor_id');
    }

    public function avaliacoes()
    {
        return $this->hasMany(Avaliacao::class);
    }

    public function avaliacaoRevisorExterno()
    {
        return $this->hasOne(AvaliacaoRevisorExterno::class);
    }

    public function coautores()
    {
        return $this->hasMany(Coautor::class)->orderBy('ordem');
    }

    public function revisores()
    {
        return $this->belongsToMany(User::class, 'artigo_revisor', 'artigo_id', 'revisor_id')
            ->withPivot(['tipo', 'aceitou_revisao', 'declarou_sem_conflito', 'data_atribuicao', 'data_resposta'])
            ->withTimestamps();
    }

    public function revisoresInternos()
    {
        return $this->revisores()->wherePivot('tipo', 'interno');
    }

    public function revisoresExternos()
    {
        return $this->revisores()->wherePivot('tipo', 'externo');
    }
}
