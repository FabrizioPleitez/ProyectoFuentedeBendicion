<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingresos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('miembro_id')->nullable()->constrained('miembros')->nullOnDelete();
            $table->string('tipo', 40);
            $table->date('fecha');
            $table->decimal('monto', 12, 2);
            $table->string('metodo_pago', 30);
            $table->string('culto', 30)->nullable();
            $table->string('motivo_culto', 160)->nullable();
            $table->string('referencia', 100)->nullable();
            $table->text('observacion')->nullable();
            $table->string('estado', 20)->default('registrado');
            $table->timestamp('anulado_at')->nullable();
            $table->string('motivo_anulacion', 500)->nullable();
            $table->timestamps();

            $table->index(['fecha', 'estado']);
            $table->index(['tipo', 'fecha']);
            $table->index(['miembro_id', 'tipo', 'fecha']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingresos');
    }
};
