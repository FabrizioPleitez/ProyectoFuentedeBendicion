<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoriaEgreso extends Model
{
    protected $table = 'categorias_egreso';

    protected $fillable = ['nombre', 'descripcion', 'activo'];

    protected $casts = ['activo' => 'boolean'];

    public function egresos(): HasMany
    {
        return $this->hasMany(Egreso::class, 'categoria_egreso_id');
    }

    public function detallesPresupuesto(): HasMany
    {
        return $this->hasMany(DetallePresupuesto::class, 'categoria_egreso_id');
    }
}
