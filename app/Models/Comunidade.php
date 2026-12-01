<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comunidade extends Model
{
    protected $table = 'comunidades';

    protected $fillable = [
        'nombre',
        'distrito',
    ];
}
