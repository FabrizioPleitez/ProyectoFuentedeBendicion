<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MetodoPago extends Model
{
    protected $table = 'metodos_pago';

    protected $fillable = ['nombre', 'descripcion', 'activo'];

    protected $casts = ['activo' => 'boolean'];

    public function ingresos(): HasMany
    {
        return $this->hasMany(Ingreso::class, 'metodo_pago_id');
    }

    public function egresos(): HasMany
    {
        return $this->hasMany(Egreso::class, 'metodo_pago_id');
    }
}
