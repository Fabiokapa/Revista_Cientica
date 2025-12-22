<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Revista extends Model
{
    protected $table = 'revistas';
    protected $fillable = [
        'nome',
        'revista_id',
        'issn',
        'area',
        'pais',
        'periodicidade',
        'email_contato',
    ];
}
