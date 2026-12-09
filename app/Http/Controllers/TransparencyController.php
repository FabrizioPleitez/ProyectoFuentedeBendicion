<?php

namespace App\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransparencyController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ], [
            'hasta.after_or_equal' => 'La fecha de «Hasta» debe ser igual o posterior a la fecha de «Desde».',
        ]);
        $start = $filters['desde'] ?? now()->startOfYear()->toDateString();
        $end = $filters['hasta'] ?? now()->toDateString();
        $income = DB::table('ingresos')->where('estado', '!=', 'anulado')->whereBetween('fecha', [$start, $end]);
        $expense = DB::table('egresos')->where('estado', '!=', 'anulado')->whereBetween('fecha', [$start, $end]);
        $startMonth = CarbonImmutable::parse($start)->startOfMonth();
        $endMonth = CarbonImmutable::parse($end)->startOfMonth();
        $monthNames = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        $months = [];
        for ($month = $startMonth; $month <= $endMonth && count($months) < 24; $month = $month->addMonth()) {
            $months[] = [
                'label' => $monthNames[(int) $month->format('n') - 1].' '.$month->format('y'),
                'income' => (float) DB::table('ingresos')->where('estado', '!=', 'anulado')->whereYear('fecha', $month->year)->whereMonth('fecha', $month->month)->sum('monto'),
                'expense' => (float) DB::table('egresos')->where('estado', '!=', 'anulado')->whereYear('fecha', $month->year)->whereMonth('fecha', $month->month)->sum('monto'),
            ];
        }
        $incomeByType = (clone $income)->select('tipo', DB::raw('SUM(monto) as total'))->groupBy('tipo')->orderByDesc('total')->get();
        $expenseByCategory = (clone $expense)->select('categoria', DB::raw('SUM(monto) as total'))->groupBy('categoria')->orderByDesc('total')->get();

        return view('transparencia.index', [
            'filters' => ['desde' => $start, 'hasta' => $end],
            'totalIncome' => (float) (clone $income)->sum('monto'),
            'totalExpense' => (float) (clone $expense)->sum('monto'),
            'movements' => (clone $income)->count() + (clone $expense)->count(),
            'incomeByType' => $incomeByType,
            'expenseByCategory' => $expenseByCategory,
            'months' => $months,
        ]);
    }
}
