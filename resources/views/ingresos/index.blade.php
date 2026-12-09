<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#10233f">
    <title>Ingresos | Fuente de Bendición</title>
    <style>
        :root { --navy:#10233f; --blue:#24568a; --gold:#c9a65b; --ink:#1c2b3d; --muted:#728095; --line:#e1e7ef; --canvas:#f2f5f9; --red:#a33b3b; }
        * { box-sizing:border-box; }
        body { min-height:100vh; margin:0; padding:38px 24px 60px; color:var(--ink); background:radial-gradient(ellipse at 90% 0%,rgb(201 166 91 / 12%),transparent 32rem),var(--canvas); font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif; -webkit-font-smoothing:antialiased; }
        .shell { width:min(100%,1120px); margin:0 auto; }
        .topbar,.heading-row,.filters,.filter-actions,.brand,.row-actions,.title-line { display:flex; align-items:center; }
        .topbar,.heading-row { justify-content:space-between; gap:20px; }
        .topbar { margin-bottom:34px; }
        .brand { gap:13px; }
        .brand-mark { display:grid; width:44px; height:44px; place-items:center; border:1px solid rgb(201 166 91 / 55%); border-radius:14px; color:var(--gold); background:var(--navy); font-family:Georgia,serif; font-weight:700; }
        .brand-title { margin:0; color:var(--navy); font-size:13px; font-weight:750; }
        .brand-subtitle { margin:4px 0 0; color:var(--muted); font-size:11px; }
        .nav-links { display:flex; align-items:center; gap:7px; }
        .nav-links a { padding:9px 12px; border-radius:9px; color:#52637a; font-size:12px; font-weight:650; text-decoration:none; }
        .nav-links a:hover { color:var(--navy); background:#e8edf4; }
        .nav-links a[aria-current="page"] { color:white; background:var(--navy); }
        .breadcrumb { display:flex; align-items:center; gap:9px; margin-bottom:12px; color:var(--muted); font-size:12px; }
        .breadcrumb a { color:var(--blue); text-decoration:none; }
        h1 { margin:0; color:var(--navy); font-size:clamp(28px,4vw,36px); letter-spacing:-.04em; }
        .intro { margin:9px 0 0; color:var(--muted); font-size:13px; line-height:1.6; }
        .button { display:inline-flex; align-items:center; justify-content:center; gap:9px; min-height:43px; padding:0 15px; border:1px solid transparent; border-radius:10px; color:inherit; font-size:12px; font-weight:700; text-decoration:none; cursor:pointer; transition:transform .18s ease,box-shadow .18s ease,background .18s ease; }
        .button:hover { transform:translateY(-1px); }
        .button-primary { color:white; background:linear-gradient(135deg,#285b91,#173c68); box-shadow:0 7px 14px rgb(23 60 104 / 18%); }
        .button-outline { border-color:#d5deea; color:#40536b; background:white; }
        .panel { margin-top:25px; overflow:hidden; border:1px solid rgb(220 228 238 / 90%); border-radius:17px; background:white; box-shadow:0 18px 50px rgb(16 35 63 / 7%); }
        .filter-panel { padding:19px 20px; }
        .filters { flex-wrap:wrap; gap:12px; }
        .filter-field { display:grid; min-width:155px; gap:7px; }
        .filter-field label { color:#40536b; font-size:11px; font-weight:700; }
        .filter-field input,.filter-field select { width:100%; min-height:41px; padding:0 11px; border:1px solid #d8e0e9; border-radius:9px; outline:none; color:var(--ink); background:white; font:inherit; font-size:12px; }
        .filter-field input:focus,.filter-field select:focus { border-color:#6489b1; box-shadow:0 0 0 3px rgb(36 86 138 / 10%); }
        .filter-actions { gap:8px; padding-top:18px; }
        .notice { margin-top:18px; padding:12px 15px; border:1px solid #cce4d6; border-radius:10px; color:#286343; background:#f3fbf6; font-size:12px; }
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; white-space:nowrap; }
        th { padding:13px 17px; border-bottom:1px solid var(--line); color:#78869a; background:#fbfcfe; font-size:10px; font-weight:750; letter-spacing:.06em; text-align:left; text-transform:uppercase; }
        td { padding:14px 17px; border-bottom:1px solid #edf0f4; color:#34465d; font-size:12px; }
        tr:last-child td { border-bottom:0; }
        .amount { color:var(--navy); font-size:13px; font-weight:750; text-align:right; }
        th.amount { text-align:right; }
        .type-label { color:var(--navy); font-weight:700; }
        .muted { color:#8793a1; }
        .badge { display:inline-flex; align-items:center; min-height:23px; padding:0 9px; border-radius:20px; font-size:10px; font-weight:700; }
        .badge-recorded { color:#356547; background:#e9f5ed; }
        .badge-void { color:#963c3c; background:#faecec; }
        .voided td:not(:last-child) { color:#9299a4; text-decoration:line-through; }
        .row-actions { justify-content:flex-end; gap:8px; }
        .void-button { padding:5px 9px; border:0; border-radius:7px; color:#9a4444; background:#fff3f3; font-size:11px; font-weight:700; cursor:pointer; }
        .void-button:hover { background:#fbe3e3; }
        .empty { padding:48px 18px; color:#7a8797; text-align:center; }
        .empty strong { display:block; margin-bottom:7px; color:#34465d; font-size:14px; }
        .visually-hidden { position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }
        .pagination { padding:15px 18px; border-top:1px solid var(--line); }
        .pagination nav { display:flex; justify-content:space-between; gap:10px; color:#68778b; font-size:12px; }
        .pagination a,.pagination span { display:inline-block; padding:7px 10px; border:1px solid var(--line); border-radius:7px; color:var(--blue); text-decoration:none; }
        @media (max-width:760px) { body{padding:24px 14px 40px}.topbar{align-items:flex-start;flex-direction:column}.nav-links{width:100%;overflow:auto}.heading-row{align-items:flex-start;flex-direction:column}.heading-row .button{width:100%}.filter-field{flex:1 1 145px}.filter-actions .button{flex:1}th,td{padding-right:12px;padding-left:12px} }
        @media (prefers-reduced-motion:reduce) { *,*::before,*::after{transition-duration:.01ms!important} }
    </style>
</head>
<body>
    <div class="shell">
                <header class="topbar">
            <div class="brand">
                <div class="brand-mark" aria-hidden="true">FB</div>
                <div>
                    <p class="brand-title">Iglesia Fuente de Bendición</p>
                    <p class="brand-subtitle">Administración financiera</p>
                </div>
            </div>

            <nav class="nav-links" aria-label="Navegación principal">
                <a href="{{ route('dashboard') }}">Resumen</a>
                <a href="{{ route('finanzas.modulos') }}">Módulos</a>
                <a href="{{ route('miembros.index') }}">Miembros</a>
                <a href="{{ route('ingresos.index') }}" aria-current="page">Ingresos</a>
            </nav>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="button button-outline" type="submit">Cerrar sesión</button>
            </form>
        </header>

        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <a href="{{ route('ingresos.index') }}">Finanzas</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Ingresos</span>
        </nav>

        <main>
            <div class="heading-row">
                <div>
                    <h1>Ingresos</h1>
                    <p class="intro">Consulta y administra las ofrendas y diezmos registrados.</p>
                </div>
                <a class="button button-primary" href="{{ route('ingresos.create') }}">
                    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" /></svg>
                    Registrar ingreso
                </a>
            </div>

            @if (session('success'))
                <div class="notice" role="status">{{ session('success') }}</div>
            @endif

            <section class="panel filter-panel" aria-label="Filtros de ingresos">
                <form action="{{ route('ingresos.index') }}" method="GET">
                    <div class="filters">
                        <div class="filter-field">
                            <label for="desde">Desde</label>
                            <input type="date" id="desde" name="desde" value="{{ $filtros['desde'] }}">
                        </div>
                        <div class="filter-field">
                            <label for="hasta">Hasta</label>
                            <input type="date" id="hasta" name="hasta" value="{{ $filtros['hasta'] }}">
                        </div>
                        <div class="filter-field">
                            <label for="tipo">Tipo de ingreso</label>
                            <select id="tipo" name="tipo">
                                <option value="">Todos los tipos</option>
                                @foreach ($tipos as $clave => $etiqueta)
                                    <option value="{{ $clave }}" @selected(($filtros['tipo'] ?? '') === $clave)>{{ $etiqueta }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="filter-actions">
                        <button class="button button-primary" type="submit">Filtrar</button>
                        <a class="button button-outline" href="{{ route('ingresos.index') }}">Limpiar filtros</a>
                    </div>
                </form>
            </section>

            <section class="panel" aria-label="Registros de ingresos">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Tipo</th>
                                <th>Detalle</th>
                                <th>Método</th>
                                <th class="amount">Monto</th>
                                <th>Estado</th>
                                <th><span class="visually-hidden">Acciones</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ingresos as $ingreso)
                                <tr @class(['voided' => $ingreso->estado === 'anulado'])>
                                    <td>{{ $ingreso->fecha->format('d/m/Y') }}</td>
                                    <td class="type-label">{{ $tipos[$ingreso->tipo] ?? $ingreso->tipo }}</td>
                                    <td>
                                        @if ($ingreso->miembro)
                                            {{ $ingreso->miembro->apellidos }}, {{ $ingreso->miembro->nombres }}
                                        @elseif ($ingreso->motivo_culto)
                                            {{ $ingreso->motivo_culto }}
                                        @elseif ($ingreso->culto === 'dominical')
                                            Culto dominical
                                        @elseif ($ingreso->culto === 'especial')
                                            Culto especial
                                        @elseif ($ingreso->referencia)
                                            Ref. {{ $ingreso->referencia }}
                                        @else
                                            <span class="muted">—</span>
                                        @endif
                                    </td>
                                    <td>{{ \App\Models\Ingreso::METODOS_PAGO[$ingreso->metodo_pago] ?? $ingreso->metodo_pago }}</td>
                                    <td class="amount">L {{ number_format((float) $ingreso->monto, 2) }}</td>
                                    <td>
                                        @if ($ingreso->estado === 'anulado')
                                            <span class="badge badge-void">Anulado</span>
                                        @else
                                            <span class="badge badge-recorded">Registrado</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($ingreso->estado !== 'anulado')
                                            <form class="row-actions" action="{{ route('ingresos.anular', $ingreso) }}" method="POST" onsubmit="const motivo = window.prompt('Motivo de anulación (opcional):'); if (motivo === null) return false; this.elements.motivo_anulacion.value = motivo.trim(); return confirm('¿Confirmar la anulación? El registro se conservará en el historial.');">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="motivo_anulacion" value="">
                                                <button class="void-button" type="submit">Anular</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="empty" colspan="7">
                                        <strong>No hay ingresos para este periodo</strong>
                                        Ajusta las fechas o registra un nuevo ingreso.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($ingresos->hasPages())
                    <div class="pagination">{{ $ingresos->links() }}</div>
                @endif
            </section>
        </main>
    </div>
</body>
</html>

