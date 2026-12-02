<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MotivoAnulacion extends Model
{
    protected $table = 'motivos_anulacion';

    protected $fillable = ['nombre', 'descripcion', 'activo'];

    protected $casts = ['activo' => 'boolean'];
}
