<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#10233f">
    <title>Miembros | Fuente de Bendición</title>

    <style>
        :root {
            color-scheme: light;
            --navy: #10233f;
            --navy-soft: #17365d;
            --blue: #285b91;
            --gold: #c9a65b;
            --ink: #1c2b3d;
            --muted: #728095;
            --line: #e1e7ef;
            --canvas: #f2f5f9;
            --white: #fff;
            --green: #24764b;
            --red: #a33b3b;
            --shadow: 0 18px 48px rgb(16 35 63 / 8%);
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 34px 24px 56px;
            color: var(--ink);
            background:
                radial-gradient(ellipse at 90% 0%, rgb(201 166 91 / 12%), transparent 32rem),
                var(--canvas);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        button, a { font: inherit; }

        .page-shell {
            width: min(100%, 1120px);
            margin: 0 auto;
        }

        .topbar, .brand, .page-heading, .heading-actions, .member-name,
        .actions, .table-heading, .pagination-summary {
            display: flex;
            align-items: center;
        }

        .topbar {
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 46px;
        }

        .brand { gap: 13px; }

        .brand-mark {
            display: grid;
            width: 46px;
            height: 46px;
            place-items: center;
            border: 1px solid rgb(201 166 91 / 55%);
            border-radius: 15px;
            color: var(--gold);
            background: var(--navy);
            font-family: Georgia, serif;
            font-size: 19px;
            font-weight: 700;
            box-shadow: 0 8px 18px rgb(16 35 63 / 15%);
        }

        .brand-name {
            margin: 0;
            color: var(--navy);
            font-size: 14px;
            font-weight: 750;
        }

        .brand-caption {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 12px;
            color: var(--muted);
            font-size: 12px;
        }

        .breadcrumb span[aria-hidden="true"] { color: #a6b0be; }

        .page-heading {
            justify-content: space-between;
            align-items: flex-end;
            gap: 24px;
            margin-bottom: 26px;
        }

        .eyebrow {
            margin: 0 0 9px;
            color: #9a7734;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            color: var(--navy);
            font-size: clamp(28px, 4vw, 38px);
            letter-spacing: -.045em;
            line-height: 1.12;
        }

        .page-description {
            margin: 10px 0 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .button-primary, .button-secondary, .button-danger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 44px;
            padding: 0 16px;
            border: 1px solid transparent;
            border-radius: 11px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
            cursor: pointer;
        }

        .button-primary {
            color: white;
            background: linear-gradient(135deg, #285b91, #173c68);
            box-shadow: 0 7px 14px rgb(23 60 104 / 18%);
        }

        .button-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 18px rgb(23 60 104 / 25%);
        }

        .notice {
            margin-bottom: 20px;
            padding: 14px 17px;
            border: 1px solid #bfe2cd;
            border-radius: 12px;
            color: #1f6842;
            background: #f0faf4;
            font-size: 13px;
            font-weight: 600;
        }

        .summary-card {
            display: flex;
            align-items: center;
            gap: 15px;
            width: fit-content;
            min-width: 220px;
            margin-bottom: 18px;
            padding: 15px 18px;
            border: 1px solid rgb(220 228 238 / 90%);
            border-radius: 14px;
            background: rgb(255 255 255 / 82%);
        }

        .summary-icon {
            display: grid;
            width: 40px;
            height: 40px;
            place-items: center;
            border-radius: 12px;
            color: var(--blue);
            background: #edf3fa;
        }

        .summary-label {
            margin: 0 0 3px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 650;
        }

        .summary-value {
            margin: 0;
            color: var(--navy);
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -.03em;
        }

        .table-card {
            overflow: hidden;
            border: 1px solid rgb(220 228 238 / 90%);
            border-radius: 18px;
            background: var(--white);
            box-shadow: var(--shadow);
        }

        .card-accent {
            height: 4px;
            background: linear-gradient(90deg, var(--gold), #e4cb8e 44%, #edf1f6 100%);
        }

        .table-heading {
            justify-content: space-between;
            gap: 18px;
            padding: 21px 24px;
            border-bottom: 1px solid var(--line);
        }

        .table-heading h2 {
            margin: 0;
            color: var(--navy);
            font-size: 15px;
            letter-spacing: -.01em;
        }

        .table-heading p {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .table-count {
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

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 13px 17px;
            color: #718096;
            background: #fafbfd;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .075em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        td {
            padding: 15px 17px;
            border-top: 1px solid #edf0f4;
            color: #526176;
            font-size: 12px;
            white-space: nowrap;
        }

        tbody tr { transition: background .15s ease; }
        tbody tr:hover { background: #fbfcfe; }

        .member-name { gap: 11px; }

        .avatar {
            display: grid;
            flex: 0 0 36px;
            width: 36px;
            height: 36px;
            place-items: center;
            border-radius: 12px;
            color: var(--blue);
            background: #edf3fa;
            font-size: 12px;
            font-weight: 800;
        }

        .member-full-name {
            color: #24364d;
            font-size: 12px;
            font-weight: 750;
        }

        .member-label {
            margin-top: 3px;
            color: #98a2b1;
            font-size: 10px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 750;
        }

        .status-yes { color: var(--green); background: #edf8f1; }
        .status-no { color: #7d8795; background: #f2f4f7; }

        .actions { gap: 7px; }

        .button-secondary, .button-danger {
            min-height: 32px;
            padding: 0 10px;
            border-color: var(--line);
            color: #526176;
            background: white;
            font-size: 11px;
        }

        .button-secondary:hover { border-color: #bac8d9; background: #f8fafc; }

        .button-danger {
            border-color: #f0dada;
            color: var(--red);
        }

        .button-danger:hover { background: #fff6f6; }

        .empty-state {
            padding: 54px 24px 58px;
            text-align: center;
        }

        .empty-icon {
            display: grid;
            width: 54px;
            height: 54px;
            margin: 0 auto 15px;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: 17px;
            color: #6684a8;
            background: #f4f7fb;
        }

        .empty-state h3 {
            margin: 0;
            color: var(--navy);
            font-size: 15px;
        }

        .empty-state p {
            margin: 7px 0 19px;
            color: var(--muted);
            font-size: 12px;
        }

        .pagination-summary {
            justify-content: space-between;
            gap: 15px;
            padding: 17px 22px;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 11px;
        }

        .pagination-links nav { display: flex; justify-content: flex-end; }
        .pagination-links svg { width: 18px; height: 18px; }

        @media (max-width: 760px) {
            body { padding: 25px 15px 40px; }
            .topbar { margin-bottom: 34px; }
            .page-heading { align-items: flex-start; flex-direction: column; }
            .page-heading .button-primary { width: 100%; }
            .summary-card { width: 100%; }
            .table-heading { padding: 18px; }
            th, td { padding-right: 13px; padding-left: 13px; }
            .pagination-summary { align-items: flex-start; flex-direction: column; }
            .pagination-links { width: 100%; }
            .pagination-links nav { justify-content: flex-start; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }

                        .nav-links {
                    display: flex;
                    align-items: center;
                    gap: 5px;
                }

                .nav-links a {
                    padding: 9px 11px;
                    border-radius: 9px;
                    color: #52637a;
                    font-size: 12px;
                    font-weight: 650;
                    text-decoration: none;
                }

                .nav-links a:hover,
                .nav-links a[aria-current="page"] {
                    color: #10233f;
                    background: #e8edf4;
                }
    </style>
</head>
<body>
   <header class="topbar">
    <div class="brand" aria-label="Iglesia Fuente de Bendición">
        <div class="brand-mark" aria-hidden="true">FB</div>
        <div>
            <p class="brand-name">Iglesia Fuente de Bendición</p>
            <p class="brand-caption">Administración financiera</p>
        </div>
    </div>
        <nav class="nav-links" aria-label="Navegación principal">
                <a href="{{ route('dashboard') }}">Resumen</a>
                <a href="{{ route('finanzas.modulos') }}">Módulos</a>
            <a href="{{ route('miembros.index') }}" aria-current="page">Miembros</a>
            <a href="{{ route('ingresos.index') }}">Ingresos</a>
            <a href="{{ route('egresos.index') }}">Egresos</a>
           
    </nav>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="button-secondary" type="submit">Cerrar sesión</button>
    </form>
</header>

        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <span>Administración</span>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Miembros</span>
        </nav>

        <section class="page-heading">
            <div>
                <p class="eyebrow">Directorio de la comunidad</p>
                <h1>Miembros</h1>
                <p class="page-description">
                    Consulta y administra la información de las personas registradas en la iglesia.
                </p>
            </div>

            <a class="button-primary" href="{{ route('miembros.create') }}">
                <svg aria-hidden="true" width="17" height="17" viewBox="0 0 20 20" fill="none">
                    <path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
                Registrar miembro
            </a>
        </section>

        @if (session('success'))
            <div class="notice" role="status">{{ session('success') }}</div>
        @endif

        <section class="summary-card" aria-label="Resumen de miembros">
            <div class="summary-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M16 20v-1.6a3.4 3.4 0 0 0-3.4-3.4H6.4A3.4 3.4 0 0 0 3 18.4V20m16 0v-1.6a3.4 3.4 0 0 0-2.4-3.25M14 4.2a3.4 3.4 0 0 1 0 6.6M9.5 11a3.4 3.4 0 1 0 0-6.8 3.4 3.4 0 0 0 0 6.8Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            <div>
                <p class="summary-label">Miembros activos</p>
                <p class="summary-value">{{ $miembros->total() }}</p>
            </div>
        </section>

        <section class="table-card" aria-labelledby="members-heading">
            <div class="card-accent" aria-hidden="true"></div>

            <div class="table-heading">
                <div>
                    <h2 id="members-heading">Listado de miembros</h2>
                    <p>Datos de contacto y compromisos registrados.</p>
                </div>
                <span class="table-count">
                    {{ $miembros->total() }} {{ $miembros->total() === 1 ? 'persona' : 'personas' }}
                </span>
            </div>

            @if ($miembros->count())
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Miembro</th>
                                <th scope="col">Teléfono</th>
                                <th scope="col">Fecha de ingreso</th>
                                <th scope="col">Ingreso mensual</th>
                                <th scope="col">Negocio</th>
                                <th scope="col">Pacto</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($miembros as $miembro)
                                <tr>
                                    <td>
                                        <div class="member-name">
                                            <span class="avatar" aria-hidden="true">
                                                {{ strtoupper(substr($miembro->nombres, 0, 1)) }}{{ strtoupper(substr($miembro->apellidos, 0, 1)) }}
                                            </span>
                                            <span>
                                                <span class="member-full-name">{{ $miembro->nombres }} {{ $miembro->apellidos }}</span>
                                                <span class="member-label">Miembro activo</span>
                                            </span>
                                        </div>
                                    </td>
                                    <td>{{ $miembro->telefono ?: 'No registrado' }}</td>
                                    <td>{{ $miembro->fecha_ingreso->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="status {{ $miembro->tiene_ingreso_mensual ? 'status-yes' : 'status-no' }}">
                                            {{ $miembro->tiene_ingreso_mensual ? 'Sí' : 'No' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status {{ $miembro->tiene_negocio ? 'status-yes' : 'status-no' }}">
                                            {{ $miembro->tiene_negocio ? 'Sí' : 'No' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status {{ $miembro->tiene_pacto ? 'status-yes' : 'status-no' }}">
                                            {{ $miembro->tiene_pacto ? 'Sí' : 'No' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a class="button-secondary" href="{{ route('miembros.edit', $miembro) }}">
                                                Editar
                                            </a>

                                            <form
                                                action="{{ route('miembros.destroy', $miembro) }}"
                                                method="POST"
                                                onsubmit="return confirm('¿Deseas desactivar este miembro?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button class="button-danger" type="submit">Desactivar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination-summary">
                    <span>
                        Mostrando {{ $miembros->firstItem() }}–{{ $miembros->lastItem() }}
                        de {{ $miembros->total() }} miembros
                    </span>
                    <div class="pagination-links">{{ $miembros->links() }}</div>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M16 20v-1.6a3.4 3.4 0 0 0-3.4-3.4H6.4A3.4 3.4 0 0 0 3 18.4V20m16 0v-1.6a3.4 3.4 0 0 0-2.4-3.25M14 4.2a3.4 3.4 0 0 1 0 6.6M9.5 11a3.4 3.4 0 1 0 0-6.8 3.4 3.4 0 0 0 0 6.8Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <h3>Aún no hay miembros registrados</h3>
                    <p>Cuando registres personas, aparecerán aquí con su información.</p>
                    <a class="button-primary" href="{{ route('miembros.create') }}">Registrar primer miembro</a>
                </div>
            @endif
        </section>
    </main>
</body>
</html>
