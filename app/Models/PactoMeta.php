<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PactoMeta extends Model
{
    protected $table = 'pactos_metas';

    protected $fillable = [
        'miembro_id', 'descripcion', 'monto_meta', 'fecha_inicio',
        'fecha_fin', 'estado', 'observacion',
    ];

    protected $casts = [
        'monto_meta' => 'decimal:2',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    public function miembro(): BelongsTo
    {
        return $this->belongsTo(Miembro::class);
    }

    public function ingresos(): HasMany
    {
        return $this->hasMany(Ingreso::class, 'pacto_id');
    }

    public function montoAcumulado(): float
    {
        return (float) $this->ingresos()->where('estado', '!=', 'anulado')->sum('monto');
    }
}
