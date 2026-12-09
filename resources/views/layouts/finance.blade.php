<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10233f">
    <title>@yield('title', 'Finanzas') | Iglesia Fuente de Bendición</title>
    <style>
        :root { color-scheme: light; --navy:#10233f; --blue:#285b91; --gold:#c9a65b; --ink:#1c2b3d; --muted:#728095; --line:#e1e7ef; --canvas:#f2f5f9; --green:#2d7852; --red:#aa4a4a; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; color:var(--ink); background:radial-gradient(ellipse at 90% 0%,rgb(201 166 91 / 12%),transparent 32rem),var(--canvas); font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif; -webkit-font-smoothing:antialiased; }
        a { color:inherit; }
        .app-shell { width:min(calc(100% - 40px),1240px); margin:0 auto; padding:28px 0 52px; }
        .topbar { display:flex; align-items:center; justify-content:space-between; gap:20px; margin-bottom:32px; }
        .brand { display:flex; align-items:center; gap:12px; min-width:max-content; }
        .brand-mark { display:grid; width:44px; height:44px; place-items:center; border:1px solid rgb(201 166 91 / 55%); border-radius:14px; color:var(--gold); background:var(--navy); font-family:Georgia,serif; font-weight:700; }
        .brand-title { margin:0; color:var(--navy); font-size:13px; font-weight:750; }
        .brand-subtitle { margin:4px 0 0; color:var(--muted); font-size:11px; }
        .nav-links { display:flex; align-items:center; gap:5px; flex-wrap:wrap; }
        .nav-links a { flex:0 0 auto; padding:9px 12px; border-radius:9px; color:#52637a; font-size:12px; font-weight:650; text-decoration:none; }
        .nav-links a:hover { color:var(--navy); background:#e8edf4; }
        .nav-links a[aria-current="page"] { color:white; background:var(--navy); }
        .logout-form { margin:0; }
        .button { display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:42px; padding:0 14px; border:1px solid #d5deea; border-radius:10px; color:#40536b; background:white; font:inherit; font-size:12px; font-weight:700; text-decoration:none; cursor:pointer; }
        .button-primary { border-color:transparent; color:white; background:linear-gradient(135deg,#285b91,#173c68); box-shadow:0 7px 14px rgb(23 60 104 / 18%); }
        .button:hover { filter:brightness(.98); }
        .page-heading { display:flex; align-items:flex-end; justify-content:space-between; gap:18px; margin-bottom:24px; }
        .eyebrow { margin:0 0 7px; color:#9a7734; font-size:10px; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
        h1 { margin:0; color:var(--navy); font-size:clamp(27px,4vw,36px); letter-spacing:-.04em; }
        .intro { max-width:700px; margin:8px 0 0; color:var(--muted); font-size:13px; line-height:1.65; }
        .panel { min-width:0; border:1px solid rgb(220 228 238 / 90%); border-radius:17px; background:white; box-shadow:0 14px 38px rgb(16 35 63 / 6%); }
        .panel-heading { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; padding:20px 22px 0; }
        .panel-heading h2 { margin:0; color:var(--navy); font-size:15px; }
        .panel-heading p { margin:5px 0 0; color:var(--muted); font-size:11px; line-height:1.5; }
        .notice { margin-bottom:18px; padding:12px 15px; border:1px solid #cce4d6; border-radius:10px; color:#286343; background:#f3fbf6; font-size:12px; }
        .error-list { margin-bottom:18px; padding:12px 15px; border:1px solid #edcccc; border-radius:10px; color:#8e3232; background:#fff7f7; font-size:12px; }
        .money { font-variant-numeric:tabular-nums; white-space:nowrap; }
        .muted { color:var(--muted); }
        .empty { padding:26px 16px; color:var(--muted); font-size:12px; text-align:center; }
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        th { padding:12px 16px; border-bottom:1px solid var(--line); color:#78869a; background:#fbfcfe; font-size:10px; font-weight:750; letter-spacing:.06em; text-align:left; text-transform:uppercase; }
        td { padding:13px 16px; border-bottom:1px solid #edf0f4; color:#34465d; font-size:12px; vertical-align:top; }
        tr:last-child td { border-bottom:0; }
        .badge { display:inline-flex; align-items:center; min-height:22px; padding:0 8px; border-radius:20px; color:#356547; background:#e9f5ed; font-size:10px; font-weight:700; }
        .badge-void { color:#963c3c; background:#faecec; }
        @media (max-width:850px) { .topbar { align-items:flex-start; flex-direction:column; gap:13px; } .page-heading { align-items:flex-start; flex-direction:column; } .page-heading .button { width:100%; } }
        @media (max-width:560px) { .app-shell { width:min(calc(100% - 26px),1240px); padding-top:19px; } .nav-links { width:100%; overflow:visible; flex-wrap:wrap; } .logout-form,.logout-form .button { width:100%; } .panel-heading { padding-right:15px; padding-left:15px; } th,td { padding-right:12px; padding-left:12px; } }
        @media (prefers-reduced-motion:reduce) { *,*::before,*::after { transition-duration:.01ms!important; } }
        @yield('styles')
    </style>
</head>
<body>
    <div class="app-shell">
        <header class="topbar">
            <div class="brand">
                <div class="brand-mark" aria-hidden="true">FB</div>
                <div><p class="brand-title">Iglesia Fuente de Bendición</p><p class="brand-subtitle">Administración financiera</p></div>
            </div>
            <nav class="nav-links" aria-label="Navegación principal">
                @if (auth()->user()?->hasPermission('dashboard.view')) <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>Resumen</a> @endif
                @if (auth()->user()?->hasPermission('income.view')) <a href="{{ route('ingresos.index') }}" @if (request()->routeIs('ingresos.*')) aria-current="page" @endif>Ingresos</a> @endif
                @if (auth()->user()?->hasPermission('expense.view')) <a href="{{ route('egresos.index') }}" @if (request()->routeIs('egresos.*')) aria-current="page" @endif>Egresos</a> @endif
                @if (auth()->user()?->hasPermission('members.view')) <a href="{{ route('miembros.index') }}" @if (request()->routeIs('miembros.*')) aria-current="page" @endif>Miembros</a> @endif
                @if (auth()->user()?->hasPermission('accounts.view')) <a href="{{ route('cuentas.index') }}" @if (request()->routeIs('cuentas.*')) aria-current="page" @endif>Cuentas</a> @endif
                @if (auth()->user()?->hasPermission('modules.view')) <a href="{{ route('finanzas.modulos') }}" @if (request()->routeIs('finanzas.*')) aria-current="page" @endif>Módulos</a> @endif
                @if (auth()->user()?->hasPermission('users.manage')) <a href="{{ route('accesos.index') }}" @if (request()->routeIs('accesos.*')) aria-current="page" @endif>Accesos</a> @endif
                @if (auth()->user()?->hasPermission('transparency.view')) <a href="{{ route('transparencia') }}" @if (request()->routeIs('transparencia')) aria-current="page" @endif>Transparencia</a> @endif
                <a href="{{ route('cuenta.seguridad') }}" @if (request()->routeIs('cuenta.seguridad*')) aria-current="page" @endif>Mi contraseña</a>
            </nav>
            @auth
                <form class="logout-form" action="{{ route('logout') }}" method="POST">@csrf<button class="button" type="submit">Cerrar sesión</button></form>
            @endauth
        </header>
        @if (session('success')) <div class="notice" role="status">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="error-list" role="alert"><strong>Revisa los datos:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
        @yield('content')
    </div>
</body>
</html>



