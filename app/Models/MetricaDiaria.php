<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetricaDiaria extends Model
{
    protected $table = 'metricas_diarias';

    protected $fillable = [
        'data',
        'total_acessos',
        'total_downloads',
        'total_citacoes',
        'total_artigos_publicados',
    ];

    protected $casts = [
        'data' => 'date',
    ];
}
