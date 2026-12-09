<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;

class AssignUserRole extends Command
{
    protected $signature = 'app:assign-role {email} {roleCode}';

    protected $description = 'Asigna un rol de la iglesia a una cuenta de usuario existente';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();
        $role = Role::where('codigo', $this->argument('roleCode'))->first();
        if ($user === null || $role === null) {
            $this->error('No se encontró el usuario o el rol indicado.');
            return self::FAILURE;
        }
        if (! $user->activo || ! $role->activo) {
            $this->error('El usuario y el rol deben estar activos.');
            return self::FAILURE;
        }
        if (! $this->confirm("¿Asignar «{$role->nombre}» a {$user->name} ({$user->email})?")) {
            $this->info('No se hicieron cambios.');
            return self::SUCCESS;
        }
        $user->rol_id = $role->id;
        $user->save();
        $this->info('El rol se asignó correctamente.');
        return self::SUCCESS;
    }
}
