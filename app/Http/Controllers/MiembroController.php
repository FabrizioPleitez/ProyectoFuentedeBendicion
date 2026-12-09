<?php

namespace App\Http\Controllers;

use App\Models\Miembro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MiembroController extends Controller
{
    public function index(): View
    {
        $miembros = Miembro::where('activo', true)
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(15);

        return view('miembros.index', compact('miembros'));
    }

    public function create(): View
    {
        return view('miembros.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Miembro::create($this->validatedData($request));

        return redirect()
            ->route('miembros.index')
            ->with('success', 'Miembro registrado correctamente.');
    }

    public function edit(Miembro $miembro): View
    {
        abort_unless($miembro->activo, 404);

        return view('miembros.edit', compact('miembro'));
    }

    public function update(Request $request, Miembro $miembro): RedirectResponse
    {
        abort_unless($miembro->activo, 404);

        $miembro->update($this->validatedData($request));

        return redirect()
            ->route('miembros.index')
            ->with('success', 'Miembro actualizado correctamente.');
    }

    public function destroy(Miembro $miembro): RedirectResponse
    {
        abort_unless($miembro->activo, 404);

        $miembro->update(['activo' => false]);

        return redirect()
            ->route('miembros.index')
            ->with('success', 'Miembro desactivado. Su historial se conservó.');
    }

    private function validatedData(Request $request): array
    {
        $datos = $request->validate([
            'nombres' => ['required', 'string', 'max:100', 'regex:/^[\pL ]+$/u'],
            'apellidos' => ['required', 'string', 'max:100', 'regex:/^[\pL ]+$/u'],
            'telefono' => ['nullable', 'regex:/^[0-9]{8,15}$/'],
            'fecha_ingreso' => ['required', 'date'],
            'tiene_ingreso_mensual' => ['sometimes', 'boolean'],
            'tiene_negocio' => ['sometimes', 'boolean'],
            'tiene_pacto' => ['sometimes', 'boolean'],
        ], [
            'nombres.regex' => 'Escribe solo letras y espacios en los nombres.',
            'apellidos.regex' => 'Escribe solo letras y espacios en los apellidos.',
            'telefono.regex' => 'El teléfono debe tener entre 8 y 15 dígitos, sin espacios ni guiones.',
        ]);

        foreach ([
            'tiene_ingreso_mensual',
            'tiene_negocio',
            'tiene_pacto',
        ] as $campo) {
            $datos[$campo] = $request->boolean($campo);
        }

        return $datos;
    }
}




