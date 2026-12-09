@extends('layouts.finance')

@section('title', 'Resumen financiero')

@section('styles')
    .filter-panel { padding:17px 20px; margin-bottom:20px; }
    .filters { display:flex; align-items:flex-end; flex-wrap:wrap; gap:12px; }
    .filter-field { display:grid; min-width:170px; gap:7px; }
    .filter-field label { color:#40536b; font-size:11px; font-weight:700; }
    .filter-field input { width:100%; min-height:40px; padding:0 11px; border:1px solid #d8e0e9; border-radius:9px; outline:none; color:var(--ink); background:white; font:inherit; font-size:12px; }
    .filter-field input:focus { border-color:#6489b1; box-shadow:0 0 0 3px rgb(36 86 138 / 10%); }
    .filter-actions { display:flex; gap:8px; }
    .metrics { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; margin-bottom:18px; }
    .metric { position:relative; overflow:hidden; padding:18px 20px; }
    .metric::before { position:absolute; inset:0 auto 0 0; width:4px; background:var(--gold); content:""; }
    .metric-label { margin:0; color:var(--muted); font-size:11px; font-weight:650; }
    .metric-value { margin:9px 0 0; color:var(--navy); font-size:clamp(20px,2.5vw,27px); font-weight:780; letter-spacing:-.04em; font-variant-numeric:tabular-nums; }
    .metric-foot { margin:6px 0 0; color:#8995a4; font-size:10px; }
    .metric.positive .metric-value { color:var(--green); }
    .metric.negative .metric-value { color:var(--red); }
    .content-grid { display:grid; grid-template-columns:minmax(0,1.4fr) minmax(280px,.8fr); gap:18px; margin-bottom:18px; }
    .chart-body { padding:18px 20px 20px; }
    .legend { display:flex; gap:18px; margin:0 0 14px; color:#66768a; font-size:10px; }
    .legend span { display:inline-flex; align-items:center; gap:7px; }
    .dot { width:8px; height:8px; border-radius:50%; background:#3f7c63; }
    .dot.expense { background:#c66f5f; }
    .chart { display:grid; grid-template-columns:repeat(6,minmax(0,1fr)); gap:10px; min-height:180px; align-items:end; padding:10px 0 0; border-bottom:1px solid var(--line); background:repeating-linear-gradient(to top,transparent 0,transparent 43px,#f0f3f7 44px); }
    .month-column { display:grid; height:100%; grid-template-rows:1fr auto; align-items:end; gap:9px; min-width:0; }
    .bar-pair { display:flex; align-items:end; justify-content:center; gap:5px; height:100%; }
    .bar { width:min(22px,35%); min-height:3px; border-radius:5px 5px 0 0; background:#3f7c63; }
    .bar.expense { background:#c66f5f; }
    .month-label { padding:0 0 8px; color:#78869a; font-size:10px; text-align:center; }
    .chart-caption { margin:12px 0 0; color:#8793a1; font-size:10px; line-height:1.5; }
    .rank-list { display:grid; gap:15px; padding:18px 20px 20px; }
    .rank-item { display:grid; gap:6px; }
    .rank-top { display:flex; align-items:baseline; justify-content:space-between; gap:10px; }
    .rank-name { overflow:hidden; color:#34465d; font-size:11px; font-weight:650; text-overflow:ellipsis; white-space:nowrap; }
    .rank-value { color:var(--navy); font-size:11px; font-weight:750; white-space:nowrap; }
    .rank-track { height:6px; overflow:hidden; border-radius:8px; background:#edf1f5; }
    .rank-fill { height:100%; border-radius:8px; background:linear-gradient(90deg,#c9a65b,#dfc787); }
    .two-columns { display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-bottom:18px; }
    .table-heading-link { color:var(--blue); font-size:11px; font-weight:700; text-decoration:none; }
    .table-heading-link:hover { text-decoration:underline; }
    .state { font-size:10px; }
    @media (max-width:950px) { .metrics { grid-template-columns:repeat(2,minmax(0,1fr)); } .content-grid { grid-template-columns:1fr; } }
    @media (max-width:760px) { .two-columns { grid-template-columns:1fr; } .filter-field { flex:1 1 135px; } .filter-actions { flex:1 1 100%; } .filter-actions .button { flex:1; } .chart { gap:4px; } .bar-pair { gap:3px; } }
    @media (max-width:400px) { .metrics { gap:9px; } .metric { padding:14px 14px 14px 17px; } .metric-value { font-size:19px; } .chart-body { padding-right:13px; padding-left:13px; } }
@endsection

@section('content')
    <main>
        <div class="page-heading">
            <div><p class="eyebrow">Finanzas de la iglesia</p><h1>Resumen financiero</h1><p class="intro">Ingresos, egresos y principales destinos del dinero, calculados a partir de los movimientos registrados. Los registros anulados no cuentan en los totales.</p></div>
            <a class="button button-primary" href="{{ route('ingresos.create') }}">＋ Registrar ingreso</a>
        </div>

        <section class="panel filter-panel" aria-label="Filtrar estadísticas por fecha">
            <form class="filters" action="{{ route('dashboard') }}" method="GET">
                <div class="filter-field"><label for="desde">Desde</label><input type="date" id="desde" name="desde" value="{{ old('desde', $filters['desde']) }}" max="{{ now()->toDateString() }}"></div>
                <div class="filter-field"><label for="hasta">Hasta</label><input type="date" id="hasta" name="hasta" value="{{ old('hasta', $filters['hasta']) }}" max="{{ now()->toDateString() }}"></div>
                <div class="filter-actions"><button class="button button-primary" type="submit">Aplicar fechas</button><a class="button" href="{{ route('dashboard') }}">Este año</a></div>
            </form>
        </section>

        <section class="metrics" aria-label="Indicadores financieros del período">
            <article class="panel metric"><p class="metric-label">Ingresos</p><p class="metric-value">L {{ number_format($totalIncome, 2) }}</p><p class="metric-foot">{{ number_format($incomeCount) }} movimientos</p></article>
            <article class="panel metric"><p class="metric-label">Egresos</p><p class="metric-value">L {{ number_format($totalExpense, 2) }}</p><p class="metric-foot">{{ number_format($expenseCount) }} movimientos</p></article>
            <article class="panel metric {{ $netBalance < 0 ? 'negative' : 'positive' }}"><p class="metric-label">Balance neto</p><p class="metric-value">L {{ number_format($netBalance, 2) }}</p><p class="metric-foot">Ingresos menos egresos</p></article>
            <article class="panel metric"><p class="metric-label">Movimiento registrado</p><p class="metric-value">{{ number_format($incomeCount + $expenseCount) }}</p><p class="metric-foot">Registros dentro del período</p></article>
        </section>

        <section class="content-grid">
            <article class="panel">
                <div class="panel-heading"><div><h2>Ingresos y egresos por mes</h2><p>Últimos seis meses. Montos en lempiras (HNL).</p></div></div>
                <div class="chart-body">
                    <p class="legend"><span><i class="dot" aria-hidden="true"></i>Ingresos</span><span><i class="dot expense" aria-hidden="true"></i>Egresos</span></p>
                    <div class="chart" role="img" aria-label="Gráfico de barras comparando ingresos y egresos en los últimos seis meses">
                        @foreach ($months as $month)
                            <div class="month-column">
                                <div class="bar-pair">
                                    <div class="bar" style="height:{{ max(3, (int) round($month['income'] / $maximumMonthTotal * 145)) }}px" title="Ingresos {{ $month['label'] }}: L {{ number_format($month['income'], 2) }}"></div>
                                    <div class="bar expense" style="height:{{ max(3, (int) round($month['expense'] / $maximumMonthTotal * 145)) }}px" title="Egresos {{ $month['label'] }}: L {{ number_format($month['expense'], 2) }}"></div>
                                </div>
                                <div class="month-label">{{ $month['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                    <p class="chart-caption">El alto de las barras representa el monto de cada mes. Consulta los importes exactos en los movimientos de ingresos y egresos.</p>
                </div>
            </article>

            <article class="panel">
                <div class="panel-heading"><div><h2>¿A dónde se va más?</h2><p>Gastos agrupados por categoría en el período seleccionado.</p></div></div>
                @if ($expenseByCategory->isNotEmpty())
                    @php($maxCategory = max(1, (float) $expenseByCategory->max('total')))
                    <div class="rank-list">
                        @foreach ($expenseByCategory as $category)
                            <div class="rank-item"><div class="rank-top"><span class="rank-name">{{ $category->categoria }}</span><span class="rank-value">L {{ number_format((float) $category->total, 2) }}</span></div><div class="rank-track"><div class="rank-fill" style="width:{{ min(100, max(2, (float) $category->total / $maxCategory * 100)) }}%"></div></div></div>
                        @endforeach
                    </div>
                @else
                    <div class="empty">No hay egresos registrados en este período.</div>
                @endif
            </article>
        </section>

        <section class="two-columns">
            <article class="panel">
                <div class="panel-heading"><div><h2>Ingresos por tipo</h2><p>Fuentes con mayor recaudación.</p></div><a class="table-heading-link" href="{{ route('ingresos.index') }}">Ver ingresos →</a></div>
                @if ($incomeByType->isNotEmpty())
                    @php($maxIncomeType = max(1, (float) $incomeByType->max('total')))
                    <div class="rank-list">@foreach ($incomeByType as $incomeType)<div class="rank-item"><div class="rank-top"><span class="rank-name">{{ $incomeLabels[$incomeType->tipo] ?? ucwords(str_replace('_', ' ', $incomeType->tipo)) }}</span><span class="rank-value">L {{ number_format((float) $incomeType->total, 2) }}</span></div><div class="rank-track"><div class="rank-fill" style="width:{{ min(100, max(2, (float) $incomeType->total / $maxIncomeType * 100)) }}%"></div></div></div>@endforeach</div>
                @else <div class="empty">No hay ingresos registrados en este período.</div> @endif
            </article>
            <article class="panel">
                <div class="panel-heading"><div><h2>Ingresos por método de pago</h2><p>Medios por los que se recibe más dinero.</p></div></div>
                @if ($incomeByMethod->isNotEmpty())
                    @php($maxMethod = max(1, (float) $incomeByMethod->max('total')))
                    <div class="rank-list">@foreach ($incomeByMethod as $method)<div class="rank-item"><div class="rank-top"><span class="rank-name">{{ $paymentLabels[$method->metodo_pago] ?? ucwords(str_replace('_', ' ', $method->metodo_pago)) }}</span><span class="rank-value">L {{ number_format((float) $method->total, 2) }}</span></div><div class="rank-track"><div class="rank-fill" style="width:{{ min(100, max(2, (float) $method->total / $maxMethod * 100)) }}%"></div></div></div>@endforeach</div>
                @else <div class="empty">No hay ingresos registrados en este período.</div> @endif
            </article>
        </section>

        <section class="two-columns">
            <article class="panel">
                <div class="panel-heading"><div><h2>Descripciones con más egreso</h2><p>Detalle textual reportado al registrar gastos.</p></div><a class="table-heading-link" href="{{ route('egresos.index') }}">Ver egresos →</a></div>
                @if ($expenseByDescription->isNotEmpty())<div class="rank-list">@foreach ($expenseByDescription as $expenseDescription)<div class="rank-item"><div class="rank-top"><span class="rank-name" title="{{ $expenseDescription->descripcion }}">{{ $expenseDescription->descripcion }}</span><span class="rank-value">L {{ number_format((float) $expenseDescription->total, 2) }}</span></div></div>@endforeach</div>@else<div class="empty">No hay egresos registrados en este período.</div>@endif
            </article>
            <article class="panel">
                <div class="panel-heading"><div><h2>Accesos rápidos</h2><p>Ir a los registros más usados.</p></div></div>
                <div class="rank-list"><a class="button" href="{{ route('egresos.create') }}">＋ Registrar egreso</a><a class="button" href="{{ route('miembros.index') }}">Ver miembros</a><a class="button" href="{{ route('finanzas.modulos') }}">Ver tablas y módulos</a></div>
            </article>
        </section>

        <section class="two-columns">
            <article class="panel">
                <div class="panel-heading"><div><h2>Ingresos recientes</h2><p>Incluye anulados, marcados en su estado.</p></div></div>
                <div class="table-wrap"><table><thead><tr><th>Fecha</th><th>Tipo</th><th>Detalle</th><th>Monto</th><th>Estado</th></tr></thead><tbody>
                    @forelse ($recentIncome as $movement)<tr><td>{{ $movement->fecha->format('d/m/Y') }}</td><td>{{ $incomeLabels[$movement->tipo] ?? $movement->tipo }}</td><td>{{ $movement->miembro?->nombres ?? $movement->referencia ?? '—' }}</td><td class="money">L {{ number_format((float) $movement->monto, 2) }}</td><td><span class="badge {{ $movement->estado === 'anulado' ? 'badge-void' : '' }}">{{ ucfirst($movement->estado) }}</span></td></tr>
                    @empty<tr><td colspan="5" class="empty">No hay ingresos en el período.</td></tr>@endforelse
                </tbody></table></div>
            </article>
            <article class="panel">
                <div class="panel-heading"><div><h2>Egresos recientes</h2><p>Incluye anulados, marcados en su estado.</p></div></div>
                <div class="table-wrap"><table><thead><tr><th>Fecha</th><th>Categoría</th><th>Detalle</th><th>Monto</th><th>Estado</th></tr></thead><tbody>
                    @forelse ($recentExpense as $movement)<tr><td>{{ $movement->fecha->format('d/m/Y') }}</td><td>{{ $movement->categoria }}</td><td>{{ $movement->descripcion }}</td><td class="money">L {{ number_format((float) $movement->monto, 2) }}</td><td><span class="badge {{ $movement->estado === 'anulado' ? 'badge-void' : '' }}">{{ ucfirst($movement->estado) }}</span></td></tr>
                    @empty<tr><td colspan="5" class="empty">No hay egresos en el período.</td></tr>@endforelse
                </tbody></table></div>
            </article>
        </section>
    </main>
@endsection



