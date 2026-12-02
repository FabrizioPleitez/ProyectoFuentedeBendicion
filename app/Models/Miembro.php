<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Miembro extends Model
{
    protected $table = 'miembros';

    protected $fillable = [
        'nombres',
        'apellidos',
        'telefono',
        'fecha_ingreso',
        'tiene_ingreso_mensual',
        'tiene_negocio',
        'tiene_pacto',
        'activo',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'tiene_ingreso_mensual' => 'boolean',
        'tiene_negocio' => 'boolean',
        'tiene_pacto' => 'boolean',
        'activo' => 'boolean',
    ];

    public function ingresos(): HasMany
    {
        return $this->hasMany(Ingreso::class);
    }

    public function pactos(): HasMany
    {
        return $this->hasMany(PactoMeta::class);
    }
}
