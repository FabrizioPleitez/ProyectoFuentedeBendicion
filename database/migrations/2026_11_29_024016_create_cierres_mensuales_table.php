<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cierres_mensuales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periodo_financiero_id')->constrained('periodos_financieros')->restrictOnDelete();
            $table->decimal('saldo_inicial', 15, 2);
            $table->decimal('total_ingresos', 15, 2)->unsigned();
            $table->decimal('total_egresos', 15, 2)->unsigned();
            $table->decimal('saldo_final', 15, 2);
            $table->timestamp('fecha_cierre');
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->string('estado', 20)->default('cerrado');
            $table->text('observacion')->nullable();
            $table->timestamp('fecha_reapertura')->nullable();
            $table->foreignId('reabierto_por')->nullable()->constrained('users')->restrictOnDelete();
            $table->text('motivo_reapertura')->nullable();
            $table->timestamps();
            $table->index(['periodo_financiero_id', 'estado']);
            $table->index(['fecha_cierre', 'estado']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cierres_mensuales');
    }
};
