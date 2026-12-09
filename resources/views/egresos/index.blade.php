<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#10233f">
    <title>Egresos | Fuente de Bendición</title>

    <style>
        :root {
            --navy: #10233f;
            --blue: #285b91;
            --gold: #c9a65b;
            --ink: #1c2b3d;
            --muted: #728095;
            --line: #e1e7ef;
            --canvas: #f2f5f9;
            --red: #a33b3b;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 32px 22px 55px;
            color: var(--ink);
            background:
                radial-gradient(ellipse at 90% 0%, rgb(201 166 91 / 12%), transparent 32rem),
                var(--canvas);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        button, a { font: inherit; }
        .shell { width: min(100%, 1120px); margin: 0 auto; }

        .topbar, .brand, .nav-links, .heading-row, .card-heading, .actions {
            display: flex;
            align-items: center;
        }

        .topbar {
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 38px;
        }

        .brand { gap: 12px; }

        .brand-mark {
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
            border: 1px solid rgb(201 166 91 / 55%);
            border-radius: 14px;
            color: var(--gold);
            background: var(--navy);
            font-family: Georgia, serif;
            font-weight: 700;
        }

        .brand-title { margin: 0; color: var(--navy); font-size: 13px; font-weight: 750; }
        .brand-subtitle { margin: 4px 0 0; color: var(--muted); font-size: 11px; }

        .nav-links { gap: 5px; }
        .nav-links a {
            padding: 9px 11px;
            border-radius: 9px;
            color: #52637a;
            font-size: 12px;
            font-weight: 650;
            text-decoration: none;
        }
        .nav-links a:hover, .nav-links a[aria-current="page"] { color: var(--navy); background: #e8edf4; }

        .logout-button, .button {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 13px;
            border: 1px solid #d5deea;
            border-radius: 10px;
            color: #40536b;
            background: white;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        .logout-button:hover, .button-outline:hover { background: #f8fafc; }

        .breadcrumb {
            display: flex;
            gap: 9px;
            margin-bottom: 12px;
            color: var(--muted);
            font-size: 12px;
        }

        h1 { margin: 0; color: var(--navy); font-size: clamp(28px, 4vw, 36px); letter-spacing: -.04em; }
        .intro { margin: 9px 0 0; color: var(--muted); font-size: 13px; line-height: 1.6; }

        .heading-row { justify-content: space-between; gap: 20px; margin-bottom: 24px; }

        .button-primary {
            border-color: transparent;
            color: white;
            background: linear-gradient(135deg, #285b91, #173c68);
            box-shadow: 0 7px 14px rgb(23 60 104 / 18%);
        }
        .button-primary:hover { transform: translateY(-1px); }

        .notice {
            margin-bottom: 18px;
            padding: 13px 15px;
            border: 1px solid #bfe2cd;
            border-radius: 11px;
            color: #1f6842;
            background: #f0faf4;
            font-size: 12px;
            font-weight: 600;
        }

        .card {
            overflow: hidden;
            border: 1px solid rgb(220 228 238 / 90%);
            border-radius: 17px;
            background: white;
            box-shadow: 0 18px 48px rgb(16 35 63 / 8%);
        }

        .accent { height: 4px; background: linear-gradient(90deg, var(--gold), #e4cb8e 44%, #edf1f6); }

        .card-heading {
            justify-content: space-between;
            gap: 16px;
            padding: 20px 22px;
            border-bottom: 1px solid var(--line);
        }

        .card-heading h2 { margin: 0; color: var(--navy); font-size: 15px; }
        .card-heading p { margin: 5px 0 0; color: var(--muted); font-size: 12px; }

        .count {
            padding: 7px 10px;
            border: 1px solid var(--line);
            border-radius: 999px;
            color: #53647a;
            background: #f8fafc;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .table-scroll { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; text-align: left; }
        th {
            padding: 13px 15px;
            color: #78869a;
            background: #fafbfd;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        td {
            padding: 14px 15px;
            border-top: 1px solid #edf0f4;
            color: #526176;
            font-size: 12px;
            vertical-align: middle;
        }
        tbody tr:hover { background: #fbfcfe; }
        th.amount, td.amount { text-align: right; white-space: nowrap; }
        td.amount { color: var(--navy); font-weight: 750; }

        .category { color: #24364d; font-weight: 750; }
        .description { max-width: 260px; color: #526176; white-space: normal; line-height: 1.5; }
        .subtext { display: block; margin-top: 4px; color: #98a2b1; font-size: 10px; }

        .badge {
            display: inline-flex;
            align-items: center;
            min-height: 23px;
            padding: 0 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 750;
        }
        .badge-recorded { color: #356547; background: #e9f5ed; }
        .badge-void { color: #963c3c; background: #faecec; }
        .voided td:not(:last-child) { color: #9299a4; }
        .void-button {
            padding: 6px 10px;
            border: 0;
            border-radius: 7px;
            color: #9a4444;
            background: #fff3f3;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }
        .void-button:hover { background: #fbe3e3; }

        .empty { padding: 48px 18px; color: #7a8797; text-align: center; }
        .empty strong { display: block; margin-bottom: 7px; color: #34465d; font-size: 14px; }

        .pagination { padding: 15px 18px; border-top: 1px solid var(--line); }
        .pagination nav { display: flex; justify-content: space-between; gap: 10px; color: #68778b; font-size: 12px; }
        .pagination a, .pagination span {
            display: inline-block;
            padding: 7px 10px;
            border: 1px solid var(--line);
            border-radius: 7px;
            color: var(--blue);
            text-decoration: none;
        }

        @media (max-width: 850px) {
            body { padding: 24px 14px 40px; }
            .topbar { align-items: flex-start; flex-direction: column; }
            .nav-links { width: 100%; overflow-x: auto; }
            .heading-row { align-items: flex-start; flex-direction: column; }
            .heading-row .button { width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: .01ms !important; }
        }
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
                <a href="{{ route('ingresos.index') }}">Ingresos</a>
                <a href="{{ route('egresos.index') }}" aria-current="page">Egresos</a>
            </nav>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout-button" type="submit">Cerrar sesión</button>
            </form>
        </header>

        <main>
            <div class="heading-row">
                <div>
                    <p class="subtext" style="margin: 0 0 8px; color: #9a7734; font-weight: 800; letter-spacing: .12em; text-transform: uppercase;">
                        Control financiero
                    </p>
                    <h1>Egresos</h1>
                    <p class="intro">Consulta los gastos registrados y conserva su historial.</p>
                </div>

                <a class="button button-primary" href="{{ route('egresos.create') }}">
                    Registrar egreso
                </a>
            </div>

            @if (session('success'))
                <div class="notice" role="status">{{ session('success') }}</div>
            @endif

            <section class="card" aria-labelledby="egresos-heading">
                <div class="accent" aria-hidden="true"></div>

                <div class="card-heading">
                    <div>
                        <h2 id="egresos-heading">Listado de egresos</h2>
                        <p>Movimientos registrados por los usuarios del sistema.</p>
                    </div>
                    <span class="count">
                        {{ $egresos->total() }} {{ $egresos->total() === 1 ? 'movimiento' : 'movimientos' }}
                    </span>
                </div>

                @if ($egresos->count())
                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Categoría y descripción</th>
                                    <th>Beneficiario</th>
                                    <th>Registrado por</th>
                                    <th>Método</th>
                                    <th class="amount">Monto</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($egresos as $egreso)
                                    <tr @class(['voided' => $egreso->estado === 'anulado'])>
                                        <td>{{ $egreso->fecha->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="category">{{ $egreso->categoria }}</span>
                                            <span class="subtext description">{{ $egreso->descripcion }}</span>
                                            @if ($egreso->referencia)
                                                <span class="subtext">Ref. {{ $egreso->referencia }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $egreso->beneficiario ?: '—' }}</td>
                                        <td>{{ $egreso->usuario?->name ?? '—' }}</td>
                                        <td>
                                            {{
                                                [
                                                    'efectivo' => 'Efectivo',
                                                    'transferencia' => 'Transferencia',
                                                    'deposito' => 'Depósito',
                                                    'cheque' => 'Cheque',
                                                ][$egreso->metodo_pago] ?? $egreso->metodo_pago
                                            }}
                                        </td>
                                        <td class="amount">L {{ number_format((float) $egreso->monto, 2) }}</td>
                                        <td>
                                            @if ($egreso->estado === 'anulado')
                                                <span class="badge badge-void">Anulado</span>
                                            @else
                                                <span class="badge badge-recorded">Registrado</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($egreso->estado !== 'anulado')
                                                <form
                                                    action="{{ route('egresos.anular', $egreso) }}"
                                                    method="POST"
                                                    onsubmit="const motivo = window.prompt('Motivo de anulación (opcional):'); if (motivo === null) return false; this.elements.motivo_anulacion.value = motivo.trim(); return confirm('¿Confirmar la anulación? El registro se conservará en el historial.');"
                                                >
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="motivo_anulacion" value="">
                                                    <button class="void-button" type="submit">Anular</button>
                                                </form>
                                            @else
                                                <span class="subtext">{{ $egreso->motivo_anulacion ?: 'Sin motivo indicado' }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($egresos->hasPages())
                        <div class="pagination">{{ $egresos->links() }}</div>
                    @endif
                @else
                    <div class="empty">
                        <strong>Todavía no hay egresos registrados</strong>
                        Usa “Registrar egreso” para agregar el primer movimiento.
                    </div>
                @endif
            </section>
        </main>
    </div>
</body>
</html>
