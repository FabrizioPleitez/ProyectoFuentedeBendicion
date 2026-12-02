<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CierreMensual extends Model
{
    protected $table = 'cierres_mensuales';

    protected $fillable = [
        'periodo_financiero_id', 'saldo_inicial', 'total_ingresos', 'total_egresos',
        'saldo_final', 'fecha_cierre', 'usuario_id', 'estado', 'observacion',
        'fecha_reapertura', 'reabierto_por', 'motivo_reapertura',
    ];

    protected $casts = [
        'saldo_inicial' => 'decimal:2',
        'total_ingresos' => 'decimal:2',
        'total_egresos' => 'decimal:2',
        'saldo_final' => 'decimal:2',
        'fecha_cierre' => 'datetime',
        'fecha_reapertura' => 'datetime',
    ];

    public function periodo(): BelongsTo
    {
        return $this->belongsTo(PeriodoFinanciero::class, 'periodo_financiero_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function reabiertoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reabierto_por');
    }
}
