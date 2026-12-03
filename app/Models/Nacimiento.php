<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nacimiento extends Model
{
    use HasFactory;

    protected $table = 'nacimientos';

    protected $fillable = [
        'id_poblador',
        'id_familia',
        'id_madre',
        'madre_dni',
        'madre_nombre_completo',
        'id_padre',
        'padre_dni',
        'padre_nombre_completo',
        'fecha_nacimiento',
        'hora_nacimiento',
        'sexo',
        'tipo_parto',
        'lugar_nacimiento',
        'observaciones',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];

    public function poblador(): BelongsTo
    {
        return $this->belongsTo(Pobladore::class, 'id_poblador');
    }

    public function familia(): BelongsTo
    {
        return $this->belongsTo(Familia::class, 'id_familia');
    }

    public function madre(): BelongsTo
    {
        return $this->belongsTo(Pobladore::class, 'id_madre');
    }

    public function padre(): BelongsTo
    {
        return $this->belongsTo(Pobladore::class, 'id_padre');
    }

    // Nombre legible de la madre (pobladora o externa)
    public function getNombreMadreMostrarAttribute(): string
    {
        if ($this->madre) {
            return trim("{$this->madre->nombres} {$this->madre->apellido_paterno} {$this->madre->apellido_materno}");
        }

        return $this->madre_nombre_completo ?: 'No registrada';
    }

    // Nombre legible del padre (poblador o externo)
    public function getNombrePadreMostrarAttribute(): string
    {
        if ($this->padre) {
            return trim("{$this->padre->nombres} {$this->padre->apellido_paterno} {$this->padre->apellido_materno}");
        }

        return $this->padre_nombre_completo ?: 'No registrado';
    }

}
