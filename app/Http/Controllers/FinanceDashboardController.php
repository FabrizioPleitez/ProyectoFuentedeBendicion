<?php

namespace App\Http\Controllers;

use App\Models\Egreso;
use App\Models\Ingreso;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FinanceDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ], [
            'desde.date' => 'Ingresa una fecha válida en el campo «Desde».',
            'hasta.date' => 'Ingresa una fecha válida en el campo «Hasta».',
            'hasta.after_or_equal' => 'La fecha de «Hasta» debe ser igual o posterior a la fecha de «Desde».',
        ]);

        $startDate = $filters['desde'] ?? now()->startOfYear()->toDateString();
        $endDate = $filters['hasta'] ?? now()->toDateString();

        $incomeQuery = Ingreso::query()
            ->where('estado', '!=', 'anulado')
            ->whereBetween('fecha', [$startDate, $endDate]);
        $expenseQuery = Egreso::query()
            ->where('estado', '!=', 'anulado')
            ->whereBetween('fecha', [$startDate, $endDate]);

        $totalIncome = (float) (clone $incomeQuery)->sum('monto');
        $totalExpense = (float) (clone $expenseQuery)->sum('monto');
        $incomeCount = (clone $incomeQuery)->count();
        $expenseCount = (clone $expenseQuery)->count();

        $incomeByType = (clone $incomeQuery)
            ->select('tipo', DB::raw('SUM(monto) as total'))
            ->groupBy('tipo')
            ->orderByDesc('total')
            ->get();

        $incomeByMethod = (clone $incomeQuery)
            ->select('metodo_pago', DB::raw('SUM(monto) as total'))
            ->groupBy('metodo_pago')
            ->orderByDesc('total')
            ->get();

        $expenseByCategory = (clone $expenseQuery)
            ->select('categoria', DB::raw('SUM(monto) as total'))
            ->groupBy('categoria')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $expenseByDescription = (clone $expenseQuery)
            ->select('descripcion', DB::raw('SUM(monto) as total'))
            ->groupBy('descripcion')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $chartStart = CarbonImmutable::now()->startOfMonth()->subMonths(5);
        $chartEnd = CarbonImmutable::now()->endOfMonth();
        $chartIncome = $this->monthlyTotals('ingresos', $chartStart, $chartEnd);
        $chartExpense = $this->monthlyTotals('egresos', $chartStart, $chartEnd);
        $months = [];
        $monthNames = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];

        for ($month = $chartStart; $month <= $chartEnd; $month = $month->addMonth()) {
            $period = $month->format('Y-m');
            $months[] = [
                'period' => $period,
                'label' => $monthNames[(int) $month->format('n') - 1],
                'income' => $chartIncome[$period] ?? 0.0,
                'expense' => $chartExpense[$period] ?? 0.0,
            ];
        }

        $maximumMonthTotal = max(1, ...array_map(
            static fn (array $month): float => max($month['income'], $month['expense']),
            $months,
        ));

        $recentIncome = Ingreso::query()
            ->whereBetween('fecha', [$startDate, $endDate])
            ->with('miembro')
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $recentExpense = Egreso::query()
            ->whereBetween('fecha', [$startDate, $endDate])
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('finanzas.dashboard', [
            'filters' => ['desde' => $startDate, 'hasta' => $endDate],
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'netBalance' => $totalIncome - $totalExpense,
            'incomeCount' => $incomeCount,
            'expenseCount' => $expenseCount,
            'incomeByType' => $incomeByType,
            'incomeByMethod' => $incomeByMethod,
            'expenseByCategory' => $expenseByCategory,
            'expenseByDescription' => $expenseByDescription,
            'months' => $months,
            'maximumMonthTotal' => $maximumMonthTotal,
            'recentIncome' => $recentIncome,
            'recentExpense' => $recentExpense,
            'incomeLabels' => Ingreso::TIPOS,
            'paymentLabels' => Ingreso::METODOS_PAGO,
        ]);
    }

    public function modules(): View
    {
        $groups = [
            'Seguridad y usuarios' => [
                'roles' => 'Roles',
                'permisos' => 'Permisos',
                'rol_permiso' => 'Permisos por rol',
            ],
            'Catálogos financieros' => [
                'tipos_ingreso' => 'Tipos de ingreso',
                'categorias_egreso' => 'Categorías de egreso',
                'metodos_pago' => 'Métodos de pago',
                'motivos_anulacion' => 'Motivos de anulación',
                'configuraciones' => 'Configuraciones',
                'cuentas_financieras' => 'Cuentas financieras',
            ],
            'Operación y control' => [
                'cultos' => 'Cultos',
                'pactos_metas' => 'Pactos y metas',
                'periodos_financieros' => 'Periodos financieros',
                'cierres_mensuales' => 'Cierres mensuales',
                'presupuestos' => 'Presupuestos',
                'detalle_presupuestos' => 'Detalle de presupuestos',
                'transferencias_internas' => 'Transferencias internas',
            ],
            'Comprobantes y auditoría' => [
                'bitacoras' => 'Bitácoras',
                'comprobantes' => 'Comprobantes',
                'confirmaciones_ofrendas' => 'Confirmaciones de ofrendas',
            ],
        ];

        $moduleGroups = [];
        foreach ($groups as $groupName => $tables) {
            $moduleGroups[$groupName] = [];
            foreach ($tables as $table => $label) {
                $moduleGroups[$groupName][] = [
                    'table' => $table,
                    'label' => $label,
                    'count' => DB::table($table)->count(),
                ];
            }
        }

        return view('finanzas.modules', ['moduleGroups' => $moduleGroups]);
    }

    /**
     * @return array<string, float>
     */
    private function monthlyTotals(string $table, CarbonImmutable $start, CarbonImmutable $end): array
    {
        /** @var Builder $query */
        $query = DB::table($table)
            ->selectRaw("DATE_FORMAT(fecha, '%Y-%m') as period, SUM(monto) as total")
            ->where('estado', '!=', 'anulado')
            ->whereBetween('fecha', [$start->toDateString(), $end->toDateString()])
            ->groupBy('period');

        return $query->pluck('total', 'period')
            ->map(static fn (mixed $total): float => (float) $total)
            ->all();
    }
}

