<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Comunidade;

class Pobladore extends Model
{
    protected $table = 'pobladores';

    protected $fillable = [
        'dni',
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        'fecha_de_nacimiento',
        'sexo',
        'direccion',
        'telefono',
        'id_comunidad',
        'estado',
    ];

    public function comunidad()
    {
        return $this->belongsTo(
            Comunidade::class,
            'id_comunidad'
        );
    }

    public function getNombreCompletoAttribute()
    {
        return trim("{$this->nombres} {$this->apellido_paterno} {$this->apellido_materno}");
    }
}
