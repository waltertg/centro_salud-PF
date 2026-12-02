<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Familia extends Model
{
    protected $table = 'familias';

    protected $fillable = [
        'id_comunidad',
        'numero_familia',
        'apellidos',
    ];

    // Relación con la comunidad
    public function comunidad(): BelongsTo
    {
        return $this->belongsTo(Comunidade::class, 'id_comunidad');
    }
}
