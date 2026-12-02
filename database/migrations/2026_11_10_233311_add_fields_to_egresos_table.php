<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('egresos', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->after('id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->date('fecha')->after('user_id');
            $table->string('categoria', 80)->after('fecha');
            $table->decimal('monto', 12, 2)->after('categoria');
            $table->string('descripcion', 500)->after('monto');
            $table->string('beneficiario', 150)->nullable()->after('descripcion');
            $table->string('metodo_pago', 30)->after('beneficiario');
            $table->string('referencia', 100)->nullable()->after('metodo_pago');
            $table->string('estado', 20)->default('registrado')->after('referencia');
            $table->timestamp('anulado_at')->nullable()->after('estado');
            $table->string('motivo_anulacion', 500)->nullable()->after('anulado_at');

            $table->index(['fecha', 'estado']);
            $table->index(['categoria', 'fecha']);
        });
    }

    public function down(): void
    {
        Schema::table('egresos', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropIndex(['fecha', 'estado']);
            $table->dropIndex(['categoria', 'fecha']);

            $table->dropColumn([
                'user_id',
                'fecha',
                'categoria',
                'monto',
                'descripcion',
                'beneficiario',
                'metodo_pago',
                'referencia',
                'estado',
                'anulado_at',
                'motivo_anulacion',
            ]);
        });
    }
};