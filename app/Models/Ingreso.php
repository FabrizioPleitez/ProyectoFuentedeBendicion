<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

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
        'tipo_ingreso_id',
        'metodo_pago_id',
        'cuenta_financiera_id',
        'culto_id',
        'pacto_id',
        'periodo_financiero_id',
        'user_id',
        'motivo_anulacion_id',
        'anulado_por',
        'reemplazo_ingreso_id',
    ];

    protected $casts = [
        'fecha' => 'date',
        'monto' => 'decimal:2',
        'anulado_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (Ingreso $ingreso) {
            if ((float) $ingreso->monto <= 0) {
                throw ValidationException::withMessages(['monto' => 'El monto debe ser mayor que cero.']);
            }
            if ($ingreso->periodo_financiero_id) {
                $periodo = PeriodoFinanciero::find($ingreso->periodo_financiero_id);
                if ($periodo?->estado === 'cerrado' && $ingreso->exists) {
                    throw ValidationException::withMessages(['periodo' => 'El periodo financiero está cerrado.']);
                }
            }
        });
    }

    public function miembro(): BelongsTo
    {
        return $this->belongsTo(Miembro::class);
    }

    public function tipoIngreso(): BelongsTo
    {
        return $this->belongsTo(TipoIngreso::class, 'tipo_ingreso_id');
    }

    public function metodoPago(): BelongsTo
    {
        return $this->belongsTo(MetodoPago::class, 'metodo_pago_id');
    }

    public function cuentaFinanciera(): BelongsTo
    {
        return $this->belongsTo(CuentaFinanciera::class, 'cuenta_financiera_id');
    }

    public function culto(): BelongsTo
    {
        return $this->belongsTo(Culto::class, 'culto_id');
    }

    public function pacto(): BelongsTo
    {
        return $this->belongsTo(PactoMeta::class, 'pacto_id');
    }

    public function periodo(): BelongsTo
    {
        return $this->belongsTo(PeriodoFinanciero::class, 'periodo_financiero_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function motivoAnulacion(): BelongsTo
    {
        return $this->belongsTo(MotivoAnulacion::class, 'motivo_anulacion_id');
    }

    public function anulador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'anulado_por');
    }

    public function reemplazo(): BelongsTo
    {
        return $this->belongsTo(Ingreso::class, 'reemplazo_ingreso_id');
    }

    public function reemplazadoPor(): HasMany
    {
        return $this->hasMany(Ingreso::class, 'reemplazo_ingreso_id');
    }

    public function comprobantes(): HasMany
    {
        return $this->hasMany(Comprobante::class);
    }

    public function confirmaciones(): HasMany
    {
        return $this->hasMany(ConfirmacionOfrenda::class);
    }
}
