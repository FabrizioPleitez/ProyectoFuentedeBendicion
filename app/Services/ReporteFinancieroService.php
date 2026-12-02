<?php

namespace App\Services;

use App\Models\CuentaFinanciera;
use App\Models\Egreso;
use App\Models\Ingreso;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReporteFinancieroService
{
    public function totalIngresos(Carbon $desde, Carbon $hasta): string
    {
        return (string) Ingreso::query()
            ->where('estado', '!=', 'anulado')
            ->whereBetween('fecha', [$desde->toDateString(), $hasta->toDateString()])
            ->sum('monto');
    }

    public function totalEgresos(Carbon $desde, Carbon $hasta): string
    {
        return (string) Egreso::query()
            ->where('estado', '!=', 'anulado')
            ->whereBetween('fecha', [$desde->toDateString(), $hasta->toDateString()])
            ->sum('monto');
    }

    public function balance(Carbon $desde, Carbon $hasta): array
    {
        $ingresos = (float) $this->totalIngresos($desde, $hasta);
        $egresos = (float) $this->totalEgresos($desde, $hasta);

        return [
            'ingresos' => $ingresos,
            'egresos' => $egresos,
            'balance' => $ingresos - $egresos,
        ];
    }

    public function ingresosPorTipo(Carbon $desde, Carbon $hasta): array
    {
        return DB::table('ingresos')
            ->leftJoin('tipos_ingreso', 'tipos_ingreso.id', '=', 'ingresos.tipo_ingreso_id')
            ->selectRaw('COALESCE(tipos_ingreso.nombre, ingresos.tipo) AS nombre')
            ->selectRaw('SUM(ingresos.monto) AS total')
            ->where('ingresos.estado', '!=', 'anulado')
            ->whereBetween('ingresos.fecha', [$desde->toDateString(), $hasta->toDateString()])
            ->groupBy('nombre')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($fila) => ['nombre' => $fila->nombre, 'total' => (float) $fila->total])
            ->all();
    }

    public function ingresosPorMetodoPago(Carbon $desde, Carbon $hasta): array
    {
        return DB::table('ingresos')
            ->leftJoin('metodos_pago', 'metodos_pago.id', '=', 'ingresos.metodo_pago_id')
            ->selectRaw('COALESCE(metodos_pago.nombre, ingresos.metodo_pago) AS nombre')
            ->selectRaw('SUM(ingresos.monto) AS total')
            ->where('ingresos.estado', '!=', 'anulado')
            ->whereBetween('ingresos.fecha', [$desde->toDateString(), $hasta->toDateString()])
            ->groupBy('nombre')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($fila) => ['nombre' => $fila->nombre, 'total' => (float) $fila->total])
            ->all();
    }

    public function ingresosPorCulto(Carbon $desde, Carbon $hasta): array
    {
        return DB::table('ingresos')
            ->leftJoin('cultos', 'cultos.id', '=', 'ingresos.culto_id')
            ->selectRaw('COALESCE(cultos.tipo_culto, ingresos.culto) AS nombre')
            ->selectRaw('SUM(ingresos.monto) AS total')
            ->where('ingresos.estado', '!=', 'anulado')
            ->whereBetween('ingresos.fecha', [$desde->toDateString(), $hasta->toDateString()])
            ->groupBy('nombre')
            ->get()
            ->map(fn ($fila) => ['nombre' => $fila->nombre, 'total' => (float) $fila->total])
            ->all();
    }

    public function egresosPorCategoria(Carbon $desde, Carbon $hasta): array
    {
        return DB::table('egresos')
            ->leftJoin('categorias_egreso', 'categorias_egreso.id', '=', 'egresos.categoria_egreso_id')
            ->selectRaw('COALESCE(categorias_egreso.nombre, egresos.categoria) AS nombre')
            ->selectRaw('SUM(egresos.monto) AS total')
            ->where('egresos.estado', '!=', 'anulado')
            ->whereBetween('egresos.fecha', [$desde->toDateString(), $hasta->toDateString()])
            ->groupBy('nombre')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($fila) => ['nombre' => $fila->nombre, 'total' => (float) $fila->total])
            ->all();
    }

    public function comparacionMensual(int $anio): array
    {
        $resultado = [];
        for ($mes = 1; $mes <= 12; $mes++) {
            $desde = Carbon::create($anio, $mes, 1)->startOfDay();
            $hasta = $desde->copy()->endOfMonth();
            $resultado[] = [
                'mes' => $mes,
                'ingresos' => (float) $this->totalIngresos($desde, $hasta),
                'egresos' => (float) $this->totalEgresos($desde, $hasta),
            ];
        }

        return $resultado;
    }

    public function saldosCuentas(): array
    {
        return CuentaFinanciera::query()
            ->where('activo', true)
            ->orderBy('nombre')
            ->get()
            ->map(function (CuentaFinanciera $cuenta) {
                $ingresos = (float) $cuenta->ingresos()->where('estado', '!=', 'anulado')->sum('monto');
                $egresos = (float) $cuenta->egresos()->where('estado', '!=', 'anulado')->sum('monto');
                $entradas = (float) $cuenta->transferenciasDestino()->where('estado', '!=', 'anulado')->sum('monto');
                $salidas = (float) $cuenta->transferenciasOrigen()->where('estado', '!=', 'anulado')->sum('monto');

                return [
                    'cuenta' => $cuenta->nombre,
                    'saldo' => (float) $cuenta->saldo_inicial + $ingresos - $egresos + $entradas - $salidas,
                ];
            })
            ->all();
    }
}
