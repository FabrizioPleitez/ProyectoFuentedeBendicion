<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountSecurityController extends Controller
{
    public function edit(): View
    {
        return view('cuenta.seguridad');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ], [
            'current_password.current_password' => 'La contraseña actual no es correcta.',
            'password.min' => 'La contraseña nueva debe tener al menos 12 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña nueva no coincide.',
        ]);
        $request->user()->password = $data['password'];
        $request->user()->save();

        return back()->with('success', 'Tu contraseña se actualizó correctamente.');
    }
}
