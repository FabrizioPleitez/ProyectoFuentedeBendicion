<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FinancialAccountController extends Controller
{
    public function index(): View
    {
        return view('cuentas.index', ['accounts' => DB::table('cuentas_financieras')->orderBy('nombre')->paginate(20)]);
    }

    public function create(): View
    {
        return view('cuentas.form', ['account' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        DB::table('cuentas_financieras')->insert($this->validated($request) + ['activo' => true, 'created_at' => now(), 'updated_at' => now()]);

        return redirect()->route('cuentas.index')->with('success', 'La cuenta se registró correctamente.');
    }

    public function edit(int $account): View
    {
        return view('cuentas.form', ['account' => DB::table('cuentas_financieras')->findOrFail($account)]);
    }

    public function update(Request $request, int $account): RedirectResponse
    {
        $row = DB::table('cuentas_financieras')->findOrFail($account);
        $data = $this->validated($request);
        if ($data['numero_cuenta'] === null) {
            $data['numero_cuenta'] = $row->numero_cuenta;
        }
        $data['updated_at'] = now();
        DB::table('cuentas_financieras')->where('id', $account)->update($data);

        return redirect()->route('cuentas.index')->with('success', 'La cuenta se actualizó correctamente.');
    }

    public function toggle(int $account): RedirectResponse
    {
        $row = DB::table('cuentas_financieras')->findOrFail($account);
        DB::table('cuentas_financieras')->where('id', $account)->update(['activo' => ! $row->activo, 'updated_at' => now()]);

        return back()->with('success', 'Se actualizó el estado de la cuenta.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'tipo_cuenta' => ['required', Rule::in(['efectivo', 'bancaria', 'ahorro', 'otra'])],
            'entidad_bancaria' => ['nullable', 'string', 'max:255'],
            'numero_cuenta' => ['nullable', 'string', 'max:255'],
            'saldo_inicial' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'fecha_saldo_inicial' => ['nullable', 'date'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
