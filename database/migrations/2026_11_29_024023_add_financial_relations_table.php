<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'rol_id')) {
                $table->foreignId('rol_id')->nullable()->after('id')->constrained('roles')->restrictOnDelete();
            }
            if (!Schema::hasColumn('users', 'activo')) {
                $table->boolean('activo')->default(true)->after('password');
            }
            if (!Schema::hasColumn('users', 'ultimo_acceso')) {
                $table->timestamp('ultimo_acceso')->nullable()->after('activo');
            }
            $table->index(['activo', 'rol_id']);
        });

        Schema::table('miembros', function (Blueprint $table) {
            $table->index(['activo', 'fecha_ingreso']);
            $table->index(['tiene_ingreso_mensual', 'activo']);
        });

        Schema::table('ingresos', function (Blueprint $table) {
            $table->decimal('monto', 15, 2)->unsigned()->change();

            if (!Schema::hasColumn('ingresos', 'tipo_ingreso_id')) {
                $table->foreignId('tipo_ingreso_id')->nullable()->constrained('tipos_ingreso')->restrictOnDelete();
            }
            if (!Schema::hasColumn('ingresos', 'metodo_pago_id')) {
                $table->foreignId('metodo_pago_id')->nullable()->constrained('metodos_pago')->restrictOnDelete();
            }
            if (!Schema::hasColumn('ingresos', 'cuenta_financiera_id')) {
                $table->foreignId('cuenta_financiera_id')->nullable()->constrained('cuentas_financieras')->restrictOnDelete();
            }
            if (!Schema::hasColumn('ingresos', 'culto_id')) {
                $table->foreignId('culto_id')->nullable()->constrained('cultos')->restrictOnDelete();
            }
            if (!Schema::hasColumn('ingresos', 'pacto_id')) {
                $table->foreignId('pacto_id')->nullable()->constrained('pactos_metas')->restrictOnDelete();
            }
            if (!Schema::hasColumn('ingresos', 'periodo_financiero_id')) {
                $table->foreignId('periodo_financiero_id')->nullable()->constrained('periodos_financieros')->restrictOnDelete();
            }
            if (!Schema::hasColumn('ingresos', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete();
            }
            if (!Schema::hasColumn('ingresos', 'motivo_anulacion_id')) {
                $table->foreignId('motivo_anulacion_id')->nullable()->constrained('motivos_anulacion')->restrictOnDelete();
            }
            if (!Schema::hasColumn('ingresos', 'anulado_por')) {
                $table->foreignId('anulado_por')->nullable()->constrained('users')->restrictOnDelete();
            }
            if (!Schema::hasColumn('ingresos', 'reemplazo_ingreso_id')) {
                $table->foreignId('reemplazo_ingreso_id')->nullable()->constrained('ingresos')->restrictOnDelete();
            }
            $table->index(['periodo_financiero_id', 'estado', 'fecha']);
            $table->index(['tipo_ingreso_id', 'fecha', 'estado']);
            $table->index(['cuenta_financiera_id', 'fecha', 'estado']);
        });

        Schema::table('egresos', function (Blueprint $table) {
            $table->decimal('monto', 15, 2)->unsigned()->change();

            if (!Schema::hasColumn('egresos', 'categoria_egreso_id')) {
                $table->foreignId('categoria_egreso_id')->nullable()->constrained('categorias_egreso')->restrictOnDelete();
            }
            if (!Schema::hasColumn('egresos', 'metodo_pago_id')) {
                $table->foreignId('metodo_pago_id')->nullable()->constrained('metodos_pago')->restrictOnDelete();
            }
            if (!Schema::hasColumn('egresos', 'cuenta_financiera_id')) {
                $table->foreignId('cuenta_financiera_id')->nullable()->constrained('cuentas_financieras')->restrictOnDelete();
            }
            if (!Schema::hasColumn('egresos', 'periodo_financiero_id')) {
                $table->foreignId('periodo_financiero_id')->nullable()->constrained('periodos_financieros')->restrictOnDelete();
            }
            if (!Schema::hasColumn('egresos', 'motivo_anulacion_id')) {
                $table->foreignId('motivo_anulacion_id')->nullable()->constrained('motivos_anulacion')->restrictOnDelete();
            }
            if (!Schema::hasColumn('egresos', 'anulado_por')) {
                $table->foreignId('anulado_por')->nullable()->constrained('users')->restrictOnDelete();
            }
            if (!Schema::hasColumn('egresos', 'comprobante')) {
                $table->string('comprobante', 150)->nullable();
            }
            $table->index(['periodo_financiero_id', 'estado', 'fecha']);
            $table->index(['categoria_egreso_id', 'fecha', 'estado']);
            $table->index(['cuenta_financiera_id', 'fecha', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::table('egresos', function (Blueprint $table) {
            $table->dropIndex(['periodo_financiero_id', 'estado', 'fecha']);
            $table->dropIndex(['categoria_egreso_id', 'fecha', 'estado']);
            $table->dropIndex(['cuenta_financiera_id', 'fecha', 'estado']);
            foreach ([
                'categoria_egreso_id',
                'metodo_pago_id',
                'cuenta_financiera_id',
                'periodo_financiero_id',
                'motivo_anulacion_id',
                'anulado_por',
            ] as $columna) {
                if (Schema::hasColumn('egresos', $columna)) {
                    $table->dropConstrainedForeignId($columna);
                }
            }
            if (Schema::hasColumn('egresos', 'comprobante')) {
                $table->dropColumn('comprobante');
            }
            $table->decimal('monto', 12, 2)->change();
        });

        Schema::table('ingresos', function (Blueprint $table) {
            $table->dropIndex(['periodo_financiero_id', 'estado', 'fecha']);
            $table->dropIndex(['tipo_ingreso_id', 'fecha', 'estado']);
            $table->dropIndex(['cuenta_financiera_id', 'fecha', 'estado']);
            foreach ([
                'tipo_ingreso_id',
                'metodo_pago_id',
                'cuenta_financiera_id',
                'culto_id',
                'pacto_id',
                'periodo_financiero_id',
                'user_id',
                'motivo_anulacion_id',
                'anulado_por',
                'reemplazo_ingreso_id',
            ] as $columna) {
                if (Schema::hasColumn('ingresos', $columna)) {
                    $table->dropConstrainedForeignId($columna);
                }
            }
            $table->decimal('monto', 12, 2)->change();
        });

        Schema::table('miembros', function (Blueprint $table) {
            $table->dropIndex(['activo', 'fecha_ingreso']);
            $table->dropIndex(['tiene_ingreso_mensual', 'activo']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['activo', 'rol_id']);
            if (Schema::hasColumn('users', 'rol_id')) {
                $table->dropConstrainedForeignId('rol_id');
            }
            foreach (['activo', 'ultimo_acceso'] as $columna) {
                if (Schema::hasColumn('users', $columna)) {
                    $table->dropColumn($columna);
                }
            }
        });
    }
};
