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
        if (!Schema::hasTable('confirmaciones_ofrendas')) {
            Schema::create('confirmaciones_ofrendas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ingreso_id')->constrained('ingresos')->restrictOnDelete();
                $table->foreignId('usuario_contador_id')->constrained('users')->restrictOnDelete();
                $table->foreignId('usuario_confirmador_id')->constrained('users')->restrictOnDelete();
                $table->decimal('monto_contado', 15, 2)->unsigned();
                $table->decimal('monto_confirmado', 15, 2)->unsigned();
                $table->decimal('diferencia', 15, 2);
                $table->timestamp('fecha_confirmacion');
                $table->text('observacion')->nullable();
                $table->string('estado', 20)->default('confirmada');
                $table->timestamps();
            });
        }

        if (!Schema::hasIndex('confirmaciones_ofrendas', ['ingreso_id', 'estado'])) {
            Schema::table('confirmaciones_ofrendas', function (Blueprint $table) {
                $table->index(['ingreso_id', 'estado'], 'conf_ofrendas_ingreso_estado_idx');
            });
        }

        if (!Schema::hasIndex('confirmaciones_ofrendas', ['usuario_contador_id', 'usuario_confirmador_id'])) {
            Schema::table('confirmaciones_ofrendas', function (Blueprint $table) {
                $table->index(
                    ['usuario_contador_id', 'usuario_confirmador_id'],
                    'conf_ofrendas_usuarios_idx'
                );
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('confirmaciones_ofrendas');
    }
};
