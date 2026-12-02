<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comprobante extends Model
{
    protected $table = 'comprobantes';

    protected $fillable = [
        'ingreso_id', 'numero_comprobante', 'fecha_emision', 'usuario_id', 'ruta_archivo', 'estado',
    ];

    protected $casts = ['fecha_emision' => 'date'];

    public function ingreso(): BelongsTo
    {
        return $this->belongsTo(Ingreso::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
