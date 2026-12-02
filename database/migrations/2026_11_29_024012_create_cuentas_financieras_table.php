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
        Schema::create('cuentas_financieras', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->enum('tipo_cuenta', ['caja', 'banco']);
            $table->string('entidad_bancaria')->nullable();
            $table->string('numero_cuenta')->nullable();
            $table->decimal('saldo_inicial', 15, 2)->unsigned();
            $table->date('fecha_saldo_inicial');
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->index(['tipo_cuenta', 'activo']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuentas_financieras');
    }
};
