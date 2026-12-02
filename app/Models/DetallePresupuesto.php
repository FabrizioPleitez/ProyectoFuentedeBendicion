<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetallePresupuesto extends Model
{
    protected $table = 'detalle_presupuestos';

    protected $fillable = ['presupuesto_id', 'categoria_egreso_id', 'monto_asignado', 'observacion'];

    protected $casts = ['monto_asignado' => 'decimal:2'];

    public function presupuesto(): BelongsTo
    {
        return $this->belongsTo(Presupuesto::class);
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaEgreso::class, 'categoria_egreso_id');
    }

    public function montoEjecutado(): float
    {
        return (float) Egreso::query()
            ->where('categoria_egreso_id', $this->categoria_egreso_id)
            ->where('estado', '!=', 'anulado')
            ->when($this->presupuesto?->periodo, function ($query, $periodo) {
                $query->whereBetween('fecha', [$periodo->fecha_inicio, $periodo->fecha_fin]);
            })
            ->sum('monto');
    }
}
