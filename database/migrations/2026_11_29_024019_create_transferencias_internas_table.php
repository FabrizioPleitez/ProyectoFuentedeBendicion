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
        Schema::create('transferencias_internas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cuenta_origen_id')->constrained('cuentas_financieras')->restrictOnDelete();
            $table->foreignId('cuenta_destino_id')->constrained('cuentas_financieras')->restrictOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->date('fecha');
            $table->decimal('monto', 15, 2)->unsigned();
            $table->string('referencia', 100)->nullable();
            $table->text('descripcion')->nullable();
            $table->string('estado', 20)->default('confirmada');
            $table->timestamps();
            $table->index(['fecha', 'estado']);
            $table->index(['cuenta_origen_id', 'cuenta_destino_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transferencias_internas');
    }
};
