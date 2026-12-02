<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CuentaFinanciera extends Model
{
    protected $table = 'cuentas_financieras';

    protected $fillable = [
        'nombre', 'tipo_cuenta', 'entidad_bancaria', 'numero_cuenta',
        'saldo_inicial', 'fecha_saldo_inicial', 'descripcion', 'activo',
    ];

    protected $casts = [
        'saldo_inicial' => 'decimal:2',
        'fecha_saldo_inicial' => 'date',
        'activo' => 'boolean',
    ];

    public function ingresos(): HasMany
    {
        return $this->hasMany(Ingreso::class, 'cuenta_financiera_id');
    }

    public function egresos(): HasMany
    {
        return $this->hasMany(Egreso::class, 'cuenta_financiera_id');
    }

    public function transferenciasOrigen(): HasMany
    {
        return $this->hasMany(TransferenciaInterna::class, 'cuenta_origen_id');
    }

    public function transferenciasDestino(): HasMany
    {
        return $this->hasMany(TransferenciaInterna::class, 'cuenta_destino_id');
    }
}
