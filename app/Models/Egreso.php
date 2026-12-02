<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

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
        'categoria_egreso_id',
        'metodo_pago_id',
        'cuenta_financiera_id',
        'periodo_financiero_id',
        'motivo_anulacion_id',
        'anulado_por',
        'comprobante',
    ];

    protected $casts = [
        'fecha' => 'date',
        'monto' => 'decimal:2',
        'anulado_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (Egreso $egreso) {
            if ((float) $egreso->monto <= 0) {
                throw ValidationException::withMessages(['monto' => 'El monto debe ser mayor que cero.']);
            }
            if ($egreso->periodo_financiero_id) {
                $periodo = PeriodoFinanciero::find($egreso->periodo_financiero_id);
                if ($periodo?->estado === 'cerrado' && $egreso->exists) {
                    throw ValidationException::withMessages(['periodo' => 'El periodo financiero está cerrado.']);
                }
            }
        });
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categoriaEgreso(): BelongsTo
    {
        return $this->belongsTo(CategoriaEgreso::class, 'categoria_egreso_id');
    }

    public function metodoPago(): BelongsTo
    {
        return $this->belongsTo(MetodoPago::class, 'metodo_pago_id');
    }

    public function cuentaFinanciera(): BelongsTo
    {
        return $this->belongsTo(CuentaFinanciera::class, 'cuenta_financiera_id');
    }

    public function periodo(): BelongsTo
    {
        return $this->belongsTo(PeriodoFinanciero::class, 'periodo_financiero_id');
    }

    public function motivoAnulacion(): BelongsTo
    {
        return $this->belongsTo(MotivoAnulacion::class, 'motivo_anulacion_id');
    }

    public function anulador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'anulado_por');
    }
}