<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class ConfirmacionOfrenda extends Model
{
    protected $table = 'confirmaciones_ofrendas';

    protected $fillable = [
        'ingreso_id', 'usuario_contador_id', 'usuario_confirmador_id',
        'monto_contado', 'monto_confirmado', 'diferencia',
        'fecha_confirmacion', 'observacion', 'estado',
    ];

    protected $casts = [
        'monto_contado' => 'decimal:2',
        'monto_confirmado' => 'decimal:2',
        'diferencia' => 'decimal:2',
        'fecha_confirmacion' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (ConfirmacionOfrenda $confirmacion) {
            if ((int) $confirmacion->usuario_contador_id === (int) $confirmacion->usuario_confirmador_id) {
                throw ValidationException::withMessages(['usuario_confirmador_id' => 'El contador y el confirmador deben ser usuarios diferentes.']);
            }
        });
    }

    public function ingreso(): BelongsTo
    {
        return $this->belongsTo(Ingreso::class);
    }

    public function contador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_contador_id');
    }

    public function confirmador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_confirmador_id');
    }
}
