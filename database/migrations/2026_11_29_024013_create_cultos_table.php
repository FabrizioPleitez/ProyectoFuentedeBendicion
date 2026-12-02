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
        Schema::create('cultos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->string('tipo_culto');
            $table->text('descripcion')->nullable();
            $table->boolean('es_especial')->default(false);
            $table->string('motivo_especial')->nullable();
            $table->text('observacion')->nullable();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['fecha', 'tipo_culto']);
            $table->index(['es_especial', 'fecha']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cultos');
    }
};
