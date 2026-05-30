<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Edicao extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'edicoes';
    protected $fillable = [
        'revista_id',
        'volume',
        'volume_numero',
        'numero',
        'destaque',
        'ano',
        'mes',
        'data_publicacao',
        'banner_edicao',
        'status',
    ];

    public function revista()
    {
        return $this->belongsTo(Revista::class);
    }

    public function artigos()
    {
        return $this->hasMany(Artigo::class);
    }
}
