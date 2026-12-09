<?php

namespace App\Http\Controllers;

use App\Models\Egreso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EgresoController extends Controller
{
    public function index(): View
    {
        $egresos = Egreso::query()
            ->with('usuario')
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(15);

        return view('egresos.index', compact('egresos'));
    }

    public function create(): View
    {
        return view('egresos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate(
            [
                'fecha' => ['required', 'date'],
                'categoria' => ['required', 'string', 'max:80', 'regex:/^[\pL ]+$/u'],
                'monto' => ['required', 'regex:/^[0-9]+(\.[0-9]{1,2})?$/', 'numeric', 'gt:0', 'max:9999999999.99'],
                'descripcion' => ['required', 'string', 'max:500'],
                'beneficiario' => ['nullable', 'string', 'max:150', 'regex:/^[\pL ]+$/u'],
                'metodo_pago' => [
                    'required',
                    Rule::in(['efectivo', 'transferencia', 'deposito', 'cheque']),
                ],
                'referencia' => ['nullable', 'string', 'max:100'],
            ],
            [
                'fecha.required' => 'Indica la fecha del egreso.',
                'categoria.required' => 'Indica la categoría.',
                'monto.gt' => 'El monto debe ser mayor que cero.',
                'descripcion.required' => 'Escribe una descripción.',
                'metodo_pago.required' => 'Selecciona el método de pago.',
                'categoria.regex' => 'Escribe solo letras y espacios en la categoría.',
                'beneficiario.regex' => 'Escribe solo letras y espacios en el beneficiario.',
                'monto.regex' => 'Ingresa solo números y, si hace falta, hasta dos decimales.',
            ]
        );

        $datos['user_id'] = $request->user()->id;
        $datos['estado'] = 'registrado';

        Egreso::create($datos);

        return redirect()
            ->route('egresos.index')
            ->with('success', 'Egreso registrado correctamente.');
    }

    public function anular(Request $request, Egreso $egreso): RedirectResponse
    {
        if ($egreso->estado === 'anulado') {
            return redirect()
                ->route('egresos.index')
                ->with('success', 'Este egreso ya estaba anulado.');
        }

        $datos = $request->validate([
            'motivo_anulacion' => ['nullable', 'string', 'max:500'],
        ]);

        $egreso->update([
            'estado' => 'anulado',
            'anulado_at' => now(),
            'motivo_anulacion' => $datos['motivo_anulacion'] ?? null,
        ]);

        return redirect()
            ->route('egresos.index')
            ->with('success', 'Egreso anulado; el registro se conservó en el historial.');
    }
}

