<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('egresos', function (Blueprint $table): void {
            if (! Schema::hasColumn('egresos', 'user_id')) {
                $table->foreignId('user_id')
                    ->after('id')
                    ->constrained('users')
                    ->restrictOnDelete();
            }

            if (! Schema::hasColumn('egresos', 'fecha')) {
                $table->date('fecha')->after('user_id');
            }
            if (! Schema::hasColumn('egresos', 'categoria')) {
                $table->string('categoria', 80)->after('fecha');
            }
            if (! Schema::hasColumn('egresos', 'monto')) {
                $table->decimal('monto', 12, 2)->after('categoria');
            }
            if (! Schema::hasColumn('egresos', 'descripcion')) {
                $table->string('descripcion', 500)->after('monto');
            }
            if (! Schema::hasColumn('egresos', 'beneficiario')) {
                $table->string('beneficiario', 150)->nullable()->after('descripcion');
            }
            if (! Schema::hasColumn('egresos', 'metodo_pago')) {
                $table->string('metodo_pago', 30)->after('beneficiario');
            }
            if (! Schema::hasColumn('egresos', 'referencia')) {
                $table->string('referencia', 100)->nullable()->after('metodo_pago');
            }
            if (! Schema::hasColumn('egresos', 'estado')) {
                $table->string('estado', 20)->default('registrado')->after('referencia');
            }
            if (! Schema::hasColumn('egresos', 'anulado_at')) {
                $table->timestamp('anulado_at')->nullable()->after('estado');
            }
            if (! Schema::hasColumn('egresos', 'motivo_anulacion')) {
                $table->string('motivo_anulacion', 500)->nullable()->after('anulado_at');
            }

            if (! Schema::hasIndex('egresos', ['fecha', 'estado'])) {
                $table->index(['fecha', 'estado']);
            }
            if (! Schema::hasIndex('egresos', ['categoria', 'fecha'])) {
                $table->index(['categoria', 'fecha']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('egresos', function (Blueprint $table): void {
            if (Schema::hasColumn('egresos', 'user_id')) {
                $table->dropForeign(['user_id']);
            }
            if (Schema::hasIndex('egresos', ['fecha', 'estado'])) {
                $table->dropIndex(['fecha', 'estado']);
            }
            if (Schema::hasIndex('egresos', ['categoria', 'fecha'])) {
                $table->dropIndex(['categoria', 'fecha']);
            }

            $columns = array_values(array_filter([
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
            ], fn (string $column): bool => Schema::hasColumn('egresos', $column)));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};