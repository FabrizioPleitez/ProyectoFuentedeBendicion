<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class CreateRoleUser extends Command
{
    protected $signature = 'app:create-role-user {name} {email} {roleCode}';

    protected $description = 'Crea una cuenta con un rol y genera una contraseña temporal';

    public function handle(): int
    {
        $email = strtolower((string) $this->argument('email'));
        $role = Role::where('codigo', $this->argument('roleCode'))->where('activo', true)->first();
        if ($role === null) {
            $this->error('No se encontró un rol activo con ese código.');
            return self::FAILURE;
        }
        if (User::where('email', $email)->exists()) {
            $this->error('Ya existe una cuenta con ese correo. No se realizaron cambios.');
            return self::FAILURE;
        }
        $name = trim((string) $this->argument('name'));
        if ($name === '' || strlen($name) > 255 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('El nombre o el correo no tienen un formato válido.');
            return self::FAILURE;
        }
        if (! $this->confirm("¿Crear la cuenta {$email} con el rol «{$role->nombre}»?")) {
            $this->info('No se hicieron cambios.');
            return self::SUCCESS;
        }
        $password = Str::random(32);
        $user = User::create(['name' => $name, 'email' => $email, 'password' => $password]);
        $user->rol_id = $role->id;
        $user->activo = true;
        $user->save();
        $this->newLine();
        $this->info('Cuenta creada. Guarda esta contraseña temporal; no se volverá a mostrar:');
        $this->line($password);

        return self::SUCCESS;
    }
}
