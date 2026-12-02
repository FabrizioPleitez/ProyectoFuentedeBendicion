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
        Schema::create('presupuestos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periodo_financiero_id')->constrained('periodos_financieros')->restrictOnDelete();
            $table->string('nombre');
            $table->decimal('monto_total', 15, 2)->unsigned();
            $table->text('descripcion')->nullable();
            $table->string('estado', 20)->default('activo');
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['periodo_financiero_id', 'estado']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presupuestos');
    }
};
