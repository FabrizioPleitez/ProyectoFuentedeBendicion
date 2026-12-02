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
        Schema::create('comprobantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingreso_id')->constrained('ingresos')->restrictOnDelete();
            $table->string('numero_comprobante')->unique();
            $table->date('fecha_emision');
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->string('ruta_archivo')->nullable();
            $table->string('estado', 20)->default('emitido');
            $table->timestamps();
            $table->index(['ingreso_id', 'estado']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comprobantes');
    }
};
