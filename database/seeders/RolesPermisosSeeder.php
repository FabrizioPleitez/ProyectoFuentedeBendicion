<?php

namespace Database\Seeders;

use App\Models\Permiso;
use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolesPermisosSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'Administrador',
            'Tesorero',
            'Pastor',
            'Usuario común',
        ];

        foreach ($roles as $nombre) {
            Rol::firstOrCreate(['nombre' => $nombre], ['activo' => true]);
        }

        $permisos = [
            ['nombre' => 'Gestionar usuarios', 'codigo' => 'usuarios.gestionar', 'modulo' => 'usuarios'],
            ['nombre' => 'Gestionar roles y permisos', 'codigo' => 'roles.gestionar', 'modulo' => 'usuarios'],
            ['nombre' => 'Registrar ingresos', 'codigo' => 'ingresos.registrar', 'modulo' => 'finanzas'],
            ['nombre' => 'Anular ingresos', 'codigo' => 'ingresos.anular', 'modulo' => 'finanzas'],
            ['nombre' => 'Registrar egresos', 'codigo' => 'egresos.registrar', 'modulo' => 'finanzas'],
            ['nombre' => 'Anular egresos', 'codigo' => 'egresos.anular', 'modulo' => 'finanzas'],
            ['nombre' => 'Cerrar periodos', 'codigo' => 'periodos.cerrar', 'modulo' => 'finanzas'],
            ['nombre' => 'Reabrir periodos', 'codigo' => 'periodos.reabrir', 'modulo' => 'finanzas'],
            ['nombre' => 'Gestionar presupuestos', 'codigo' => 'presupuestos.gestionar', 'modulo' => 'finanzas'],
            ['nombre' => 'Ver reportes financieros', 'codigo' => 'reportes.ver', 'modulo' => 'reportes'],
        ];

        foreach ($permisos as $datos) {
            Permiso::firstOrCreate(['codigo' => $datos['codigo']], $datos);
        }

        $administrador = Rol::where('nombre', 'Administrador')->first();
        $tesorero = Rol::where('nombre', 'Tesorero')->first();
        $pastor = Rol::where('nombre', 'Pastor')->first();

        if ($administrador) {
            $administrador->permisos()->syncWithoutDetaching(
                Permiso::query()->pluck('id')->all()
            );
        }
        if ($tesorero) {
            $tesorero->permisos()->syncWithoutDetaching(
                Permiso::whereIn('codigo', [
                    'ingresos.registrar',
                    'ingresos.anular',
                    'egresos.registrar',
                    'egresos.anular',
                    'periodos.cerrar',
                    'periodos.reabrir',
                    'presupuestos.gestionar',
                    'reportes.ver',
                ])->pluck('id')->all()
            );
        }
        if ($pastor) {
            $pastor->permisos()->syncWithoutDetaching(
                Permiso::where('codigo', 'reportes.ver')->pluck('id')->all()
            );
        }
    }
}
