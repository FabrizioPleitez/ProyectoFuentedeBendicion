<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class ChurchRolesSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'dashboard.view' => ['Ver resumen financiero', 'Finanzas'],
            'transparency.view' => ['Ver informe de transparencia', 'Transparencia'],
            'modules.view' => ['Ver módulos del sistema', 'Sistema'],
            'members.view' => ['Ver miembros', 'Miembros'],
            'members.manage' => ['Administrar miembros', 'Miembros'],
            'income.view' => ['Ver ingresos', 'Ingresos'],
            'income.manage' => ['Registrar y anular ingresos', 'Ingresos'],
            'expense.view' => ['Ver egresos', 'Egresos'],
            'expense.manage' => ['Registrar y anular egresos', 'Egresos'],
            'accounts.view' => ['Ver cuentas financieras', 'Cuentas'],
            'accounts.manage' => ['Administrar cuentas financieras', 'Cuentas'],
            'users.manage' => ['Administrar usuarios', 'Accesos'],
        ];

        $permissionIds = [];
        foreach ($permissions as $code => [$name, $module]) {
            $permissionIds[$code] = Permission::updateOrCreate(
                ['codigo' => $code],
                ['nombre' => $name, 'modulo' => $module],
            )->id;
        }

        $roles = [
            'encargado_iglesia' => ['Encargado de la Iglesia', 'Acceso total a la administración, los datos y la configuración del programa.', array_keys($permissions)],
            'administrador_finanzas_miembros' => ['Administrador de Finanzas y Miembros', 'Gestiona los miembros, ingresos, egresos y cuentas financieras.', ['dashboard.view', 'modules.view', 'members.view', 'members.manage', 'income.view', 'income.manage', 'expense.view', 'expense.manage', 'accounts.view', 'accounts.manage']],
            'miembro_iglesia' => ['Miembro de la Iglesia', 'Consulta el resumen agregado para transparencia, sin acceso a datos personales ni edición.', ['transparency.view']],
        ];

        foreach ($roles as $code => [$name, $description, $allowed]) {
            $role = Role::updateOrCreate(
                ['codigo' => $code],
                ['nombre' => $name, 'descripcion' => $description, 'activo' => true],
            );
            $role->permissions()->sync(collect($allowed)->map(fn (string $permission): int => $permissionIds[$permission])->all());
        }
    }
}
