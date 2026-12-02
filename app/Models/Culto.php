<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class Culto extends Model
{
    protected $table = 'cultos';

    protected $fillable = [
        'fecha', 'tipo_culto', 'descripcion', 'es_especial',
        'motivo_especial', 'observacion', 'usuario_id',
    ];

    protected $casts = [
        'fecha' => 'date',
        'es_especial' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Culto $culto) {
            if ($culto->es_especial && blank($culto->motivo_especial)) {
                throw ValidationException::withMessages(['motivo_especial' => 'El culto especial requiere un motivo obligatorio.']);
            }
        });
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function ingresos(): HasMany
    {
        return $this->hasMany(Ingreso::class, 'culto_id');
    }
}
