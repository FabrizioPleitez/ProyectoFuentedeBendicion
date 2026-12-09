<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ingreso extends Model
{
    public const TIPOS = [
        'ofrenda_general' => 'Ofrenda general',
        'diezmo_mensual' => 'Diezmo mensual',
        'diezmo_negocio' => 'Diezmo de negocio',
        'ofrenda_pacto' => 'Ofrenda de pacto',
    ];

    public const METODOS_PAGO = [
        'efectivo' => 'Efectivo',
        'transferencia' => 'Transferencia',
        'deposito' => 'Depósito',
        'cheque' => 'Cheque',
    ];

    public const CULTOS = [
        'dominical' => 'Culto dominical',
        'especial' => 'Culto especial',
    ];

    protected $fillable = [
        'miembro_id',
        'tipo',
        'fecha',
        'monto',
        'metodo_pago',
        'culto',
        'motivo_culto',
        'referencia',
        'observacion',
        'estado',
        'anulado_at',
        'motivo_anulacion',
    ];

    protected $casts = [
        'fecha' => 'date',
        'monto' => 'decimal:2',
        'anulado_at' => 'datetime',
    ];

    public function miembro(): BelongsTo
    {
        return $this->belongsTo(Miembro::class);
    }
}
