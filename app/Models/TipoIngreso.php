<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoIngreso extends Model
{
    protected $table = 'tipos_ingreso';

    protected $fillable = ['nombre', 'descripcion', 'requiere_miembro', 'activo'];

    protected $casts = [
        'requiere_miembro' => 'boolean',
        'activo' => 'boolean',
    ];

    public function ingresos(): HasMany
    {
        return $this->hasMany(Ingreso::class, 'tipo_ingreso_id');
    }
}
