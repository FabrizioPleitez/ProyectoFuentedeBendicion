<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('rol_id')->nullable()->after('id')->constrained('roles')->restrictOnDelete();
            $table->boolean('activo')->default(true)->after('password');
            $table->timestamp('ultimo_acceso')->nullable()->after('activo');
            $table->index(['rol_id', 'activo']);
        });

        Schema::table('ingresos', function (Blueprint $table): void {
            $table->foreignId('tipo_ingreso_id')->nullable()->after('miembro_id')->constrained('tipos_ingreso')->restrictOnDelete();
            $table->foreignId('metodo_pago_id')->nullable()->after('tipo_ingreso_id')->constrained('metodos_pago')->restrictOnDelete();
            $table->foreignId('cuenta_financiera_id')->nullable()->after('metodo_pago_id')->constrained('cuentas_financieras')->restrictOnDelete();
            $table->foreignId('culto_id')->nullable()->after('cuenta_financiera_id')->constrained('cultos')->restrictOnDelete();
            $table->foreignId('pacto_meta_id')->nullable()->after('culto_id')->constrained('pactos_metas')->restrictOnDelete();
            $table->foreignId('periodo_financiero_id')->nullable()->after('pacto_meta_id')->constrained('periodos_financieros')->restrictOnDelete();
            $table->foreignId('usuario_id')->nullable()->after('periodo_financiero_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('motivo_anulacion_id')->nullable()->after('usuario_id')->constrained('motivos_anulacion')->restrictOnDelete();
            $table->timestamp('fecha_anulacion')->nullable()->after('anulado_at');
            $table->foreignId('anulado_por')->nullable()->after('fecha_anulacion')->constrained('users')->restrictOnDelete();
            $table->foreignId('reemplazado_por_ingreso_id')->nullable()->after('anulado_por')->constrained('ingresos')->restrictOnDelete();
            $table->index(['tipo_ingreso_id', 'fecha']);
            $table->index(['metodo_pago_id', 'fecha']);
            $table->index(['cuenta_financiera_id', 'fecha']);
            $table->index(['periodo_financiero_id', 'estado']);
            $table->index(['culto_id', 'fecha']);
        });

        Schema::table('egresos', function (Blueprint $table): void {
            $table->foreignId('categoria_egreso_id')->nullable()->after('categoria')->constrained('categorias_egreso')->restrictOnDelete();
            $table->foreignId('metodo_pago_id')->nullable()->after('metodo_pago')->constrained('metodos_pago')->restrictOnDelete();
            $table->foreignId('cuenta_financiera_id')->nullable()->after('metodo_pago_id')->constrained('cuentas_financieras')->restrictOnDelete();
            $table->foreignId('periodo_financiero_id')->nullable()->after('cuenta_financiera_id')->constrained('periodos_financieros')->restrictOnDelete();
            $table->foreignId('motivo_anulacion_id')->nullable()->after('motivo_anulacion')->constrained('motivos_anulacion')->restrictOnDelete();
            $table->timestamp('fecha_anulacion')->nullable()->after('anulado_at');
            $table->foreignId('anulado_por')->nullable()->after('fecha_anulacion')->constrained('users')->restrictOnDelete();
            $table->string('comprobante')->nullable()->after('referencia');
            $table->index(['categoria_egreso_id', 'fecha']);
            $table->index(['metodo_pago_id', 'fecha']);
            $table->index(['cuenta_financiera_id', 'fecha']);
            $table->index(['periodo_financiero_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::table('egresos', function (Blueprint $table): void {
            $table->dropForeign(['categoria_egreso_id']);
            $table->dropForeign(['metodo_pago_id']);
            $table->dropForeign(['cuenta_financiera_id']);
            $table->dropForeign(['periodo_financiero_id']);
            $table->dropForeign(['motivo_anulacion_id']);
            $table->dropForeign(['anulado_por']);
            $table->dropIndex(['categoria_egreso_id', 'fecha']);
            $table->dropIndex(['metodo_pago_id', 'fecha']);
            $table->dropIndex(['cuenta_financiera_id', 'fecha']);
            $table->dropIndex(['periodo_financiero_id', 'estado']);
            $table->dropColumn([
                'categoria_egreso_id', 'metodo_pago_id', 'cuenta_financiera_id',
                'periodo_financiero_id', 'motivo_anulacion_id', 'fecha_anulacion',
                'anulado_por', 'comprobante',
            ]);
        });

        Schema::table('ingresos', function (Blueprint $table): void {
            $table->dropForeign(['tipo_ingreso_id']);
            $table->dropForeign(['metodo_pago_id']);
            $table->dropForeign(['cuenta_financiera_id']);
            $table->dropForeign(['culto_id']);
            $table->dropForeign(['pacto_meta_id']);
            $table->dropForeign(['periodo_financiero_id']);
            $table->dropForeign(['usuario_id']);
            $table->dropForeign(['motivo_anulacion_id']);
            $table->dropForeign(['anulado_por']);
            $table->dropForeign(['reemplazado_por_ingreso_id']);
            $table->dropIndex(['tipo_ingreso_id', 'fecha']);
            $table->dropIndex(['metodo_pago_id', 'fecha']);
            $table->dropIndex(['cuenta_financiera_id', 'fecha']);
            $table->dropIndex(['periodo_financiero_id', 'estado']);
            $table->dropIndex(['culto_id', 'fecha']);
            $table->dropColumn([
                'tipo_ingreso_id', 'metodo_pago_id', 'cuenta_financiera_id', 'culto_id',
                'pacto_meta_id', 'periodo_financiero_id', 'usuario_id', 'motivo_anulacion_id',
                'fecha_anulacion', 'anulado_por', 'reemplazado_por_ingreso_id',
            ]);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['rol_id']);
            $table->dropIndex(['rol_id', 'activo']);
            $table->dropColumn(['rol_id', 'activo', 'ultimo_acceso']);
        });
    }
};
