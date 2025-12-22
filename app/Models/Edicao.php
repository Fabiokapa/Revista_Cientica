<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Edicao extends Model
{
    use HasFactory;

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
