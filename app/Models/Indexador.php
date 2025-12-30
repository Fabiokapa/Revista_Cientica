<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Indexador extends Model
{

    use HasFactory;

    protected $table = 'indexador';
    protected $fillable = ['nome', 'logo'];
    
}
