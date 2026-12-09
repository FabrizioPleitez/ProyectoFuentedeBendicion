@extends('layouts.finance')

@section('title', 'Módulos financieros')

@section('styles')
    .module-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
    .module-group { overflow:hidden; }
    .module-list { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; padding:18px 20px 20px; }
    .module-card { display:flex; align-items:center; justify-content:space-between; gap:12px; min-height:68px; padding:12px 14px; border:1px solid #e7ebf1; border-radius:11px; background:#fcfdff; }
    .module-name { color:#34465d; font-size:12px; font-weight:650; }
    .module-table { display:block; margin-top:4px; color:#8793a1; font-family:ui-monospace,monospace; font-size:10px; }
    .module-count { flex:0 0 auto; display:grid; min-width:34px; height:30px; place-items:center; padding:0 7px; border-radius:9px; color:var(--navy); background:#edf2f8; font-size:11px; font-weight:750; }
    .module-note { margin:18px 0 0; padding:13px 15px; border:1px solid #e9dfc6; border-radius:11px; color:#735e2d; background:#fffaf0; font-size:11px; line-height:1.6; }
    @media (max-width:780px) { .module-grid { grid-template-columns:1fr; } }
    @media (max-width:480px) { .module-list { grid-template-columns:1fr; padding:14px; } }
@endsection

@section('content')
    <main>
        <div class="page-heading"><div><p class="eyebrow">Base de datos</p><h1>Módulos financieros</h1><p class="intro">Vista de las tablas nuevas y los registros actuales. El número indica cuántas filas tiene cada tabla.</p></div><a class="button button-primary" href="{{ route('dashboard') }}">← Volver al resumen</a></div>
        <div class="module-grid">
            @foreach ($moduleGroups as $groupName => $modules)
                <section class="panel module-group" aria-label="{{ $groupName }}">
                    <div class="panel-heading"><div><h2>{{ $groupName }}</h2><p>{{ count($modules) }} tablas</p></div></div>
                    <div class="module-list">
                        @foreach ($modules as $module)
                            <div class="module-card"><div><span class="module-name">{{ $module['label'] }}</span><span class="module-table">{{ $module['table'] }}</span></div><span class="module-count" aria-label="{{ $module['count'] }} registros">{{ $module['count'] }}</span></div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
        <p class="module-note">Esta pantalla es de consulta. Las tablas aún no tienen formularios propios para crear, editar o eliminar registros; los movimientos existentes de ingresos, egresos y miembros se administran desde sus pantallas actuales.</p>
    </main>
@endsection
