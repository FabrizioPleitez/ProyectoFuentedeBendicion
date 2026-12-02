<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodoFinanciero extends Model
{
    protected $table = 'periodos_financieros';

    protected $fillable = ['anio', 'mes', 'fecha_inicio', 'fecha_fin', 'estado', 'observacion'];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    public function cierres(): HasMany
    {
        return $this->hasMany(CierreMensual::class);
    }

    public function presupuestos(): HasMany
    {
        return $this->hasMany(Presupuesto::class);
    }

    public function ingresos(): HasMany
    {
        return $this->hasMany(Ingreso::class);
    }

    public function egresos(): HasMany
    {
        return $this->hasMany(Egreso::class);
    }
}
