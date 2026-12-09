@extends('layouts.finance')
@section('title','Cambiar contraseña')
@section('styles')
.security-form{max-width:560px;padding:22px}.field{display:grid;gap:7px;margin-bottom:15px}.field label{color:#40536b;font-size:11px;font-weight:700}.field input{min-height:42px;padding:0 11px;border:1px solid #d8e0e9;border-radius:9px;font:inherit;font-size:12px}.hint{margin:0 0 18px;color:var(--muted);font-size:11px}
@endsection
@section('content')
<div class="page-heading"><div><p class="eyebrow">Seguridad de la cuenta</p><h1>Cambiar contraseña</h1><p class="intro">Actualiza tu contraseña de acceso. Usa al menos 12 caracteres.</p></div></div>
<form class="panel security-form" method="POST" action="{{ route('cuenta.seguridad.update') }}">@csrf @method('PUT')<div class="field"><label for="current_password">Contraseña actual</label><input id="current_password" type="password" name="current_password" autocomplete="current-password" required></div><div class="field"><label for="password">Nueva contraseña</label><input id="password" type="password" name="password" autocomplete="new-password" minlength="12" required></div><div class="field"><label for="password_confirmation">Confirmar nueva contraseña</label><input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="12" required></div><p class="hint">No uses una contraseña que ya compartas con otras personas.</p><button class="button button-primary">Actualizar contraseña</button></form>
@endsection
