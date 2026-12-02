<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class TransferenciaInterna extends Model
{
    protected $table = 'transferencias_internas';

    protected $fillable = [
        'cuenta_origen_id', 'cuenta_destino_id', 'usuario_id', 'fecha',
        'monto', 'referencia', 'descripcion', 'estado',
    ];

    protected $casts = ['monto' => 'decimal:2', 'fecha' => 'date'];

    protected static function booted(): void
    {
        static::saving(function (TransferenciaInterna $transferencia) {
            if ((float) $transferencia->monto <= 0) {
                throw ValidationException::withMessages(['monto' => 'El monto debe ser mayor que cero.']);
            }
            if ($transferencia->cuenta_origen_id === $transferencia->cuenta_destino_id) {
                throw ValidationException::withMessages(['cuenta_destino_id' => 'La cuenta de destino debe ser diferente a la cuenta de origen.']);
            }
        });
    }

    public function cuentaOrigen(): BelongsTo
    {
        return $this->belongsTo(CuentaFinanciera::class, 'cuenta_origen_id');
    }

    public function cuentaDestino(): BelongsTo
    {
        return $this->belongsTo(CuentaFinanciera::class, 'cuenta_destino_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
