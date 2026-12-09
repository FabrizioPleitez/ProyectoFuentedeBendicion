<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Egreso extends Model
{
    protected $fillable = [
        'user_id',
        'fecha',
        'categoria',
        'monto',
        'descripcion',
        'beneficiario',
        'metodo_pago',
        'referencia',
        'estado',
        'anulado_at',
        'motivo_anulacion',
    ];

    protected $casts = [
        'fecha' => 'date',
        'monto' => 'decimal:2',
        'anulado_at' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}