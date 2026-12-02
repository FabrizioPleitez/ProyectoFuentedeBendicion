<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('egresos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('fecha');
            $table->string('categoria', 80);
            $table->decimal('monto', 12, 2);
            $table->string('descripcion', 500);
            $table->string('beneficiario', 150)->nullable();
            $table->string('metodo_pago', 30);
            $table->string('referencia', 100)->nullable();
            $table->string('estado', 20)->default('registrado');
            $table->timestamp('anulado_at')->nullable();
            $table->string('motivo_anulacion', 500)->nullable();
            $table->timestamps();

            $table->index(['fecha', 'estado']);
            $table->index(['categoria', 'fecha']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('egresos');
    }
};