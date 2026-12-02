<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#10233f">
    <title>Registrar ingreso | Fuente de Bendición</title>
    <style>
        :root { --navy:#10233f; --blue:#24568a; --gold:#c9a65b; --ink:#1c2b3d; --muted:#728095; --line:#e1e7ef; --canvas:#f2f5f9; --red:#a33b3b; }
        * { box-sizing:border-box; }
        body { min-height:100vh; margin:0; padding:38px 24px 60px; color:var(--ink); background:radial-gradient(ellipse at 90% 0%,rgb(201 166 91 / 12%),transparent 32rem),var(--canvas); font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif; -webkit-font-smoothing:antialiased; }
        .shell { width:min(100%,980px); margin:0 auto; }
        .topbar,.brand,.back-link,.section-heading,.form-footer,.actions { display:flex; align-items:center; }
        .topbar,.form-footer { justify-content:space-between; gap:18px; }
        .topbar { margin-bottom:34px; }
        .brand { gap:13px; }
        .brand-mark { display:grid; width:44px; height:44px; place-items:center; border:1px solid rgb(201 166 91 / 55%); border-radius:14px; color:var(--gold); background:var(--navy); font-family:Georgia,serif; font-weight:700; }
        .brand-title { margin:0; color:var(--navy); font-size:13px; font-weight:750; }
        .brand-subtitle { margin:4px 0 0; color:var(--muted); font-size:11px; }
        .back-link { gap:8px; min-height:41px; padding:0 13px; border:1px solid #d5deea; border-radius:10px; color:#40536b; background:white; font-size:12px; font-weight:700; text-decoration:none; }
        .breadcrumb { display:flex; align-items:center; gap:9px; margin-bottom:12px; color:var(--muted); font-size:12px; }
        .breadcrumb a { color:var(--blue); text-decoration:none; }
        h1 { margin:0; color:var(--navy); font-size:clamp(28px,4vw,36px); letter-spacing:-.04em; }
        .intro { margin:9px 0 0; color:var(--muted); font-size:13px; line-height:1.6; }
        .card { margin-top:25px; overflow:hidden; border:1px solid rgb(220 228 238 / 90%); border-radius:18px; background:white; box-shadow:0 18px 50px rgb(16 35 63 / 8%); }
        .accent { height:4px; background:linear-gradient(90deg,var(--gold),#e4cb8e 44%,#edf1f6 100%); }
        .content { padding:clamp(22px,4vw,36px); }
        .section-heading { align-items:flex-start; gap:12px; margin-bottom:25px; }
        .section-icon { display:grid; flex:0 0 40px; width:40px; height:40px; place-items:center; border-radius:13px; color:var(--blue); background:#edf3fa; }
        .section-heading h2 { margin:1px 0 5px; color:var(--navy); font-size:16px; }
        .section-heading p { margin:0; color:var(--muted); font-size:12px; line-height:1.5; }
        .grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:19px 22px; }
        .field { min-width:0; }
        .field[hidden] { display:none; }
        .field label { display:block; margin-bottom:8px; color:#34465d; font-size:12px; font-weight:700; }
        .required { color:#b3842f; }
        .field input,.field select,.field textarea { display:block; width:100%; min-height:47px; padding:0 13px; border:1px solid #d8e0e9; border-radius:10px; outline:none; color:var(--ink); background:#fff; font:inherit; font-size:13px; transition:border-color .18s ease,box-shadow .18s ease; }
        .field textarea { min-height:92px; padding:12px 13px; resize:vertical; }
        .field input:focus,.field select:focus,.field textarea:focus { border-color:#6489b1; box-shadow:0 0 0 4px rgb(36 86 138 / 11%); }
        .field input::placeholder,.field textarea::placeholder { color:#a5afbc; }
        .field-error { margin:7px 0 0; color:var(--red); font-size:11px; }
        .hint { margin:7px 0 0; color:#8793a1; font-size:11px; }
        .money-wrap { position:relative; }
        .money-prefix { position:absolute; top:50%; left:13px; color:#8390a0; font-size:12px; transform:translateY(-50%); }
        .money-wrap input { padding-left:34px; }
        .alert { margin-bottom:21px; padding:15px 17px; border:1px solid #ead194; border-radius:12px; color:#6c5929; background:#fff9e9; font-size:12px; line-height:1.6; }
        .alert strong { color:#5c481c; }
        .alert label { display:flex; align-items:center; gap:9px; margin-top:10px; color:#53431f; font-weight:700; cursor:pointer; }
        .alert input { width:16px; height:16px; accent-color:var(--blue); }
        .errors { margin-bottom:20px; padding:14px 17px; border:1px solid #efc5c5; border-radius:11px; color:#8e3232; background:#fff7f7; font-size:12px; }
        .errors ul { margin:5px 0 0; padding-left:18px; line-height:1.6; }
        .form-footer { margin-top:29px; padding-top:22px; border-top:1px solid var(--line); }
        .note { display:flex; align-items:center; gap:8px; color:#8793a1; font-size:11px; }
        .actions { gap:9px; }
        .button { display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:44px; padding:0 16px; border:1px solid transparent; border-radius:10px; font-size:12px; font-weight:700; text-decoration:none; cursor:pointer; transition:transform .18s ease,box-shadow .18s ease; }
        .button:hover { transform:translateY(-1px); }
        .button-secondary { border-color:#d5deea; color:#40536b; background:white; }
        .button-primary { color:white; background:linear-gradient(135deg,#285b91,#173c68); box-shadow:0 7px 14px rgb(23 60 104 / 18%); }
        @media(max-width:680px) { body{padding:24px 14px 40px}.topbar{align-items:flex-start}.brand-title{font-size:12px}.grid{grid-template-columns:1fr;gap:16px}.form-footer{align-items:stretch;flex-direction:column}.actions{width:100%}.actions .button{flex:1} }
        @media(prefers-reduced-motion:reduce) { *,*::before,*::after{transition-duration:.01ms!important} }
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
            <a class="back-link" href="{{ route('ingresos.index') }}">
                <svg aria-hidden="true" width="15" height="15" viewBox="0 0 20 20" fill="none"><path d="M12.5 4.5 7 10l5.5 5.5M7.5 10H17" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
                Volver a ingresos
            </a>
        </header>

        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <a href="{{ route('ingresos.index') }}">Ingresos</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Nuevo registro</span>
        </nav>

        <main>
            <h1>Registrar ingreso</h1>
            <p class="intro">Registra una ofrenda o diezmo con sus detalles para mantener el historial financiero completo.</p>

            <section class="card">
                <div class="accent" aria-hidden="true"></div>
                <div class="content">
                    @if ($errors->any())
                        <div class="errors" role="alert" aria-live="polite">
                            <strong>Revisa estos datos:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session()->has('duplicate_warning'))
                        <div class="alert" role="alert">
                            <strong>Este miembro ya tiene un registro igual en ese mes</strong>
                            (L {{ number_format((float) session('duplicate_warning.monto'), 2) }}, {{ session('duplicate_warning.fecha') }}).
                            Revísalo; si es correcto, marca la casilla para continuar.
                            <label for="confirmar_duplicado">
                                <input type="checkbox" id="confirmar_duplicado" name="confirmar_duplicado" value="1" form="income-form" @checked(old('confirmar_duplicado'))>
                                Registrar de todos modos
                            </label>
                        </div>
                    @endif

                    <div class="section-heading">
                        <div class="section-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 3v18m5-14.5c-.8-1-2.2-1.5-4-1.5-2.4 0-4 1.1-4 2.8 0 4.4 8 2.1 8 6.5 0 1.7-1.7 2.7-4 2.7-1.9 0-3.6-.6-4.5-1.7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" /></svg>
                        </div>
                        <div>
                            <h2>Detalles del ingreso</h2>
                            <p>Completa los datos del movimiento. Los campos con <span class="required">*</span> son obligatorios.</p>
                        </div>
                    </div>

                    <form id="income-form" action="{{ route('ingresos.store') }}" method="POST">
                        @csrf
                        <div class="grid">
                            <div class="field">
                                <label for="tipo">Tipo de ingreso <span class="required">*</span></label>
                                <select id="tipo" name="tipo" required>
                                    <option value="">Selecciona un tipo</option>
                                    @foreach ($tipos as $clave => $etiqueta)
                                        <option value="{{ $clave }}" @selected(old('tipo') === $clave)>{{ $etiqueta }}</option>
                                    @endforeach
                                </select>
                                @error('tipo') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field">
                                <label for="fecha">Fecha <span class="required">*</span></label>
                                <input type="date" id="fecha" name="fecha" value="{{ old('fecha', now()->toDateString()) }}" required>
                                @error('fecha') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field">
                                <label for="monto">Monto (L) <span class="required">*</span></label>
                                <div class="money-wrap">
                                    <span class="money-prefix" aria-hidden="true">L</span>
                                    <input type="number" id="monto" name="monto" value="{{ old('monto') }}" min="0.01" max="9999999999.99" step="0.01" placeholder="0.00" inputmode="decimal" required>
                                </div>
                                @error('monto') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field">
                                <label for="metodo_pago">Método de pago <span class="required">*</span></label>
                                <select id="metodo_pago" name="metodo_pago" required>
                                    <option value="">Selecciona un método</option>
                                    @foreach ($metodosPago as $clave => $etiqueta)
                                        <option value="{{ $clave }}" @selected(old('metodo_pago') === $clave)>{{ $etiqueta }}</option>
                                    @endforeach
                                </select>
                                @error('metodo_pago') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field" id="member-field">
                                <label for="miembro_id">Miembro <span class="required" id="member-required">*</span></label>
                                <select id="miembro_id" name="miembro_id">
                                    <option value="">Selecciona un miembro</option>
                                    @foreach ($miembros as $miembro)
                                        <option value="{{ $miembro->id }}" @selected((string) old('miembro_id') === (string) $miembro->id)>{{ $miembro->apellidos }}, {{ $miembro->nombres }}</option>
                                    @endforeach
                                </select>
                                <p class="hint" id="member-hint">Obligatorio para registrar diezmos.</p>
                                @error('miembro_id') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field" id="worship-field">
                                <label for="culto">Culto <span class="required">*</span></label>
                                <select id="culto" name="culto">
                                    <option value="">Selecciona el culto</option>
                                    @foreach ($cultos as $clave => $etiqueta)
                                        <option value="{{ $clave }}" @selected(old('culto') === $clave)>{{ $etiqueta }}</option>
                                    @endforeach
                                </select>
                                @error('culto') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field" id="reason-field">
                                <label for="motivo_culto">Motivo del culto especial <span class="required">*</span></label>
                                <input type="text" id="motivo_culto" name="motivo_culto" value="{{ old('motivo_culto') }}" maxlength="160" placeholder="Ej. Vigilia de oración">
                                @error('motivo_culto') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field">
                                <label for="referencia">Referencia <span class="muted">(opcional)</span></label>
                                <input type="text" id="referencia" name="referencia" value="{{ old('referencia') }}" maxlength="100" placeholder="N.º de recibo o transferencia">
                                @error('referencia') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field">
                                <label for="observacion">Observación <span class="muted">(opcional)</span></label>
                                <textarea id="observacion" name="observacion" maxlength="2000" placeholder="Agrega un detalle útil para el historial">{{ old('observacion') }}</textarea>
                                @error('observacion') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="form-footer">
                            <div class="note">
                                <svg aria-hidden="true" width="15" height="15" viewBox="0 0 20 20" fill="none"><path d="M10 2.5 4 5v4.3c0 3.7 2.5 6.7 6 8.2 3.5-1.5 6-4.5 6-8.2V5l-6-2.5Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round" /></svg>
                                Los ingresos anulados se conservarán en el historial.
                            </div>
                            <div class="actions">
                                <a class="button button-secondary" href="{{ route('ingresos.index') }}">Cancelar</a>
                                <button class="button button-primary" type="submit">Guardar ingreso</button>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </div>

    <script>
        (() => {
            const tipo = document.getElementById('tipo');
            const miembro = document.getElementById('miembro_id');
            const miembroSeccion = document.getElementById('member-field');
            const culto = document.getElementById('culto');
            const cultoSeccion = document.getElementById('worship-field');
            const motivo = document.getElementById('motivo_culto');
            const motivoSeccion = document.getElementById('reason-field');

            const actualizarCampos = () => {
                const esDiezmo = ['diezmo_mensual', 'diezmo_negocio'].includes(tipo.value);
                const puedeAsociarMiembro = esDiezmo || tipo.value === 'ofrenda_pacto';
                const esOfrendaGeneral = tipo.value === 'ofrenda_general';
                const cultoEspecial = esOfrendaGeneral && culto.value === 'especial';

                miembroSeccion.hidden = !puedeAsociarMiembro;
                miembro.disabled = !puedeAsociarMiembro;
                miembro.required = esDiezmo;
                document.getElementById('member-required').hidden = !esDiezmo;
                document.getElementById('member-hint').hidden = !esDiezmo;

                cultoSeccion.hidden = !esOfrendaGeneral;
                culto.disabled = !esOfrendaGeneral;
                culto.required = esOfrendaGeneral;

                motivoSeccion.hidden = !cultoEspecial;
                motivo.disabled = !cultoEspecial;
                motivo.required = cultoEspecial;
            };

            tipo.addEventListener('change', actualizarCampos);
            culto.addEventListener('change', actualizarCampos);
            actualizarCampos();
        })();
    </script>
</body>
</html>
