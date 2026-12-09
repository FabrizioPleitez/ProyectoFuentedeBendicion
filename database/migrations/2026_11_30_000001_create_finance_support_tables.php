<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('nombre')->unique();
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('permisos', function (Blueprint $table): void {
            $table->id();
            $table->string('nombre');
            $table->string('codigo')->unique();
            $table->string('modulo');
            $table->text('descripcion')->nullable();
            $table->timestamps();
            $table->index('modulo');
        });

        Schema::create('rol_permiso', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('rol_id')->constrained('roles')->restrictOnDelete();
            $table->foreignId('permiso_id')->constrained('permisos')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['rol_id', 'permiso_id']);
        });

        Schema::create('tipos_ingreso', function (Blueprint $table): void {
            $table->id();
            $table->string('nombre')->unique();
            $table->text('descripcion')->nullable();
            $table->boolean('requiere_miembro')->default(false);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('categorias_egreso', function (Blueprint $table): void {
            $table->id();
            $table->string('nombre')->unique();
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('metodos_pago', function (Blueprint $table): void {
            $table->id();
            $table->string('nombre')->unique();
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('motivos_anulacion', function (Blueprint $table): void {
            $table->id();
            $table->string('nombre')->unique();
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('configuraciones', function (Blueprint $table): void {
            $table->id();
            $table->string('clave')->unique();
            $table->text('valor')->nullable();
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        Schema::create('cuentas_financieras', function (Blueprint $table): void {
            $table->id();
            $table->string('nombre');
            $table->string('tipo_cuenta', 20);
            $table->string('entidad_bancaria')->nullable();
            $table->string('numero_cuenta')->nullable();
            $table->decimal('saldo_inicial', 15, 2)->default(0);
            $table->date('fecha_saldo_inicial')->nullable();
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->index(['tipo_cuenta', 'activo']);
        });

        Schema::create('cultos', function (Blueprint $table): void {
            $table->id();
            $table->date('fecha');
            $table->string('tipo_culto', 40);
            $table->text('descripcion')->nullable();
            $table->boolean('es_especial')->default(false);
            $table->string('motivo_especial')->nullable();
            $table->text('observacion')->nullable();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['fecha', 'tipo_culto']);
        });

        Schema::create('pactos_metas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('miembro_id')->constrained('miembros')->restrictOnDelete();
            $table->text('descripcion');
            $table->decimal('monto_meta', 15, 2)->nullable();
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->string('estado', 30)->default('activo');
            $table->text('observacion')->nullable();
            $table->timestamps();
            $table->index(['miembro_id', 'estado']);
            $table->index(['fecha_inicio', 'fecha_fin']);
        });

        Schema::create('periodos_financieros', function (Blueprint $table): void {
            $table->id();
            $table->unsignedSmallInteger('anio');
            $table->unsignedTinyInteger('mes');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->string('estado', 20)->default('abierto');
            $table->text('observacion')->nullable();
            $table->timestamps();
            $table->unique(['anio', 'mes']);
            $table->index(['estado', 'fecha_inicio']);
        });

        Schema::create('cierres_mensuales', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('periodo_financiero_id')->constrained('periodos_financieros')->restrictOnDelete();
            $table->decimal('saldo_inicial', 15, 2);
            $table->decimal('total_ingresos', 15, 2);
            $table->decimal('total_egresos', 15, 2);
            $table->decimal('saldo_final', 15, 2);
            $table->timestamp('fecha_cierre');
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->string('estado', 20)->default('cerrado');
            $table->text('observacion')->nullable();
            $table->timestamp('fecha_reapertura')->nullable();
            $table->foreignId('reabierto_por')->nullable()->constrained('users')->restrictOnDelete();
            $table->text('motivo_reapertura')->nullable();
            $table->timestamps();
            $table->index(['periodo_financiero_id', 'fecha_cierre']);
        });

        Schema::create('presupuestos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('periodo_financiero_id')->constrained('periodos_financieros')->restrictOnDelete();
            $table->string('nombre');
            $table->decimal('monto_total', 15, 2);
            $table->text('descripcion')->nullable();
            $table->string('estado', 20)->default('activo');
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['periodo_financiero_id', 'estado']);
        });

        Schema::create('detalle_presupuestos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('presupuesto_id')->constrained('presupuestos')->restrictOnDelete();
            $table->foreignId('categoria_egreso_id')->constrained('categorias_egreso')->restrictOnDelete();
            $table->decimal('monto_asignado', 15, 2);
            $table->text('observacion')->nullable();
            $table->timestamps();
            $table->unique(['presupuesto_id', 'categoria_egreso_id']);
        });

        Schema::create('transferencias_internas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('cuenta_origen_id')->constrained('cuentas_financieras')->restrictOnDelete();
            $table->foreignId('cuenta_destino_id')->constrained('cuentas_financieras')->restrictOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->date('fecha');
            $table->decimal('monto', 15, 2);
            $table->string('referencia')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('estado', 20)->default('registrada');
            $table->timestamps();
            $table->index(['fecha', 'estado']);
            $table->index(['cuenta_origen_id', 'fecha']);
            $table->index(['cuenta_destino_id', 'fecha']);
        });

        Schema::create('bitacoras', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('accion', 60);
            $table->string('modulo', 80);
            $table->string('entidad', 100)->nullable();
            $table->unsignedBigInteger('registro_id')->nullable();
            $table->text('descripcion')->nullable();
            $table->json('valores_anteriores')->nullable();
            $table->json('valores_nuevos')->nullable();
            $table->ipAddress('direccion_ip')->nullable();
            $table->timestamps();
            $table->index(['modulo', 'created_at']);
            $table->index(['entidad', 'registro_id']);
        });

        Schema::create('comprobantes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('ingreso_id')->constrained('ingresos')->restrictOnDelete();
            $table->string('numero_comprobante')->unique();
            $table->date('fecha_emision');
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->string('ruta_archivo')->nullable();
            $table->string('estado', 20)->default('emitido');
            $table->timestamps();
            $table->index(['fecha_emision', 'estado']);
        });

        Schema::create('confirmaciones_ofrendas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('ingreso_id')->constrained('ingresos')->restrictOnDelete();
            $table->foreignId('usuario_contador_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('usuario_confirmador_id')->constrained('users')->restrictOnDelete();
            $table->decimal('monto_contado', 15, 2);
            $table->decimal('monto_confirmado', 15, 2);
            $table->decimal('diferencia', 15, 2);
            $table->timestamp('fecha_confirmacion');
            $table->text('observacion')->nullable();
            $table->string('estado', 20)->default('confirmada');
            $table->timestamps();
            $table->index(['fecha_confirmacion', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('confirmaciones_ofrendas');
        Schema::dropIfExists('comprobantes');
        Schema::dropIfExists('bitacoras');
        Schema::dropIfExists('transferencias_internas');
        Schema::dropIfExists('detalle_presupuestos');
        Schema::dropIfExists('presupuestos');
        Schema::dropIfExists('cierres_mensuales');
        Schema::dropIfExists('periodos_financieros');
        Schema::dropIfExists('pactos_metas');
        Schema::dropIfExists('cultos');
        Schema::dropIfExists('cuentas_financieras');
        Schema::dropIfExists('configuraciones');
        Schema::dropIfExists('motivos_anulacion');
        Schema::dropIfExists('metodos_pago');
        Schema::dropIfExists('categorias_egreso');
        Schema::dropIfExists('tipos_ingreso');
        Schema::dropIfExists('rol_permiso');
        Schema::dropIfExists('permisos');
        Schema::dropIfExists('roles');
    }
};
