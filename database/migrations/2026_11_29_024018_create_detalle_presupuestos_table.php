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
        Schema::create('detalle_presupuestos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('presupuesto_id')->constrained('presupuestos')->cascadeOnDelete();
            $table->foreignId('categoria_egreso_id')->constrained('categorias_egreso')->restrictOnDelete();
            $table->decimal('monto_asignado', 15, 2)->unsigned();
            $table->text('observacion')->nullable();
            $table->timestamps();
            $table->unique(['presupuesto_id', 'categoria_egreso_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_presupuestos');
    }
};
