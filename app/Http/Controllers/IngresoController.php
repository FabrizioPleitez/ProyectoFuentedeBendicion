<?php

namespace App\Http\Controllers;

use App\Models\Ingreso;
use App\Models\Miembro;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class IngresoController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
            'tipo' => ['nullable', Rule::in(array_keys(Ingreso::TIPOS))],
        ]);

        $filtros['desde'] = $filtros['desde'] ?? now()->startOfMonth()->toDateString();
        $filtros['hasta'] = $filtros['hasta'] ?? now()->toDateString();

        $ingresos = Ingreso::query()
            ->with('miembro')
            ->when($filtros['desde'] ?? null, fn ($query, $desde) => $query->whereDate('fecha', '>=', $desde))
            ->when($filtros['hasta'] ?? null, fn ($query, $hasta) => $query->whereDate('fecha', '<=', $hasta))
            ->when($filtros['tipo'] ?? null, fn ($query, $tipo) => $query->where('tipo', $tipo))
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('ingresos.index', [
            'ingresos' => $ingresos,
            'filtros' => $filtros,
            'tipos' => Ingreso::TIPOS,
        ]);
    }

    public function create(): View
    {
        return view('ingresos.create', [
            'miembros' => Miembro::query()
                ->where('activo', true)
                ->orderBy('apellidos')
                ->orderBy('nombres')
                ->get(),
            'tipos' => Ingreso::TIPOS,
            'metodosPago' => Ingreso::METODOS_PAGO,
            'cultos' => Ingreso::CULTOS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'tipo' => ['required', Rule::in(array_keys(Ingreso::TIPOS))],
            'fecha' => ['required', 'date'],
            'monto' => ['required', 'regex:/^[0-9]+(\.[0-9]{1,2})?$/', 'numeric', 'gt:0', 'max:9999999999.99'],
            'metodo_pago' => ['required', Rule::in(array_keys(Ingreso::METODOS_PAGO))],
            'miembro_id' => [
                'nullable',
                'required_if:tipo,diezmo_mensual,diezmo_negocio',
                'integer',
                Rule::exists('miembros', 'id')->where(fn (QueryBuilder $query) => $query->where('activo', true)),
            ],
            'culto' => ['nullable', 'required_if:tipo,ofrenda_general', Rule::in(array_keys(Ingreso::CULTOS))],
            'motivo_culto' => ['nullable', 'required_if:culto,especial', 'string', 'max:160'],
            'referencia' => ['nullable', 'string', 'max:100'],
            'observacion' => ['nullable', 'string', 'max:2000'],
            'confirmar_duplicado' => ['sometimes', 'boolean'],
        ], [
            'miembro_id.required_if' => 'Selecciona el miembro para registrar este diezmo.',
            'miembro_id.exists' => 'El miembro seleccionado no está activo.',
            'motivo_culto.required_if' => 'Indica el motivo del culto especial.',
            'monto.regex' => 'Ingresa solo números y, si hace falta, hasta dos decimales.',
        ]);

        $esDiezmo = in_array($datos['tipo'], ['diezmo_mensual', 'diezmo_negocio'], true);

        if ($esDiezmo) {
            $fecha = Carbon::parse($datos['fecha']);
            $duplicado = Ingreso::query()
                ->where('miembro_id', $datos['miembro_id'])
                ->where('tipo', $datos['tipo'])
                ->where('monto', $datos['monto'])
                ->where('estado', 'registrado')
                ->whereBetween('fecha', [$fecha->copy()->startOfMonth()->toDateString(), $fecha->copy()->endOfMonth()->toDateString()])
                ->orderBy('fecha')
                ->first();

            if ($duplicado !== null && ! $request->boolean('confirmar_duplicado')) {
                return back()
                    ->withInput()
                    ->with('duplicate_warning', [
                        'monto' => $duplicado->monto,
                        'fecha' => $duplicado->fecha->format('d/m/Y'),
                    ]);
            }
        }

        $datos['miembro_id'] = $datos['miembro_id'] ?? null;
        $datos['culto'] = $datos['tipo'] === 'ofrenda_general' ? ($datos['culto'] ?? null) : null;
        $datos['motivo_culto'] = $datos['culto'] === 'especial' ? ($datos['motivo_culto'] ?? null) : null;
        $datos['estado'] = 'registrado';

        unset($datos['confirmar_duplicado']);

        Ingreso::create($datos);

        return redirect()
            ->route('ingresos.index')
            ->with('success', 'Ingreso registrado correctamente.');
    }

    public function anular(Request $request, Ingreso $ingreso): RedirectResponse
    {
        if ($ingreso->estado === 'anulado') {
            return redirect()
                ->route('ingresos.index')
                ->with('success', 'Este ingreso ya estaba anulado.');
        }

        $datos = $request->validate([
            'motivo_anulacion' => ['nullable', 'string', 'max:500'],
        ]);

        $ingreso->update([
            'estado' => 'anulado',
            'anulado_at' => now(),
            'motivo_anulacion' => $datos['motivo_anulacion'] ?? null,
        ]);

        return redirect()
            ->route('ingresos.index')
            ->with('success', 'Ingreso anulado; el registro se conservó en el historial.');
    }
}


