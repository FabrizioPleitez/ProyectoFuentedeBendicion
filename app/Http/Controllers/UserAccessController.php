<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserAccessController extends Controller
{
    public function index(): View
    {
        return view('accesos.index', [
            'users' => User::with('role')->orderBy('name')->paginate(20),
            'roles' => Role::where('activo', true)->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
            'rol_id' => ['required', 'integer', Rule::exists('roles', 'id')->where('activo', true)],
        ], [
            'password.min' => 'La contraseña debe tener al menos 12 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
        ]);
        $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']]);
        $user->rol_id = $data['rol_id'];
        $user->activo = true;
        $user->save();

        return back()->with('success', 'La cuenta de usuario se creó correctamente.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 422, 'Para cambiar tu propio acceso, solicita el cambio a otro encargado.');
        $data = $request->validate([
            'rol_id' => ['required', 'integer', Rule::exists('roles', 'id')->where('activo', true)],
            'activo' => ['required', 'boolean'],
        ]);
        $user->rol_id = $data['rol_id'];
        $user->activo = (bool) $data['activo'];
        $user->save();

        return back()->with('success', 'Se actualizaron el rol y el estado de acceso.');
    }
}
