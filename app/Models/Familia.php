<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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

    // Relación con los pobladores integrantes de la familia
    public function pobladores(): BelongsToMany
    {
        return $this->belongsToMany(
            Pobladore::class,
            'familias_pobladores',
            'id_familia',
            'id_poblador'
        )->withPivot('parentesco')
         ->withTimestamps();
    }
}
