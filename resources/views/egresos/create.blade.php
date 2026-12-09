<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#10233f">
    <title>Registrar egreso | Fuente de Bendición</title>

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

        button, input, select, textarea { font: inherit; }
        .shell { width: min(100%, 980px); margin: 0 auto; }

        .topbar, .brand, .nav-links, .footer, .actions {
            display: flex;
            align-items: center;
        }

        .topbar {
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 40px;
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

        .logout-button:hover, .button-secondary:hover { background: #f8fafc; }

        .breadcrumb {
            display: flex;
            gap: 9px;
            margin-bottom: 12px;
            color: var(--muted);
            font-size: 12px;
        }
        .breadcrumb a { color: var(--blue); text-decoration: none; }

        h1 {
            margin: 0;
            color: var(--navy);
            font-size: clamp(27px, 4vw, 36px);
            letter-spacing: -.04em;
        }

        .intro { margin: 9px 0 24px; color: var(--muted); font-size: 13px; line-height: 1.6; }

        .card {
            overflow: hidden;
            border: 1px solid rgb(220 228 238 / 90%);
            border-radius: 18px;
            background: white;
            box-shadow: 0 18px 48px rgb(16 35 63 / 8%);
        }

        .accent { height: 4px; background: linear-gradient(90deg, var(--gold), #e4cb8e 44%, #edf1f6); }
        .content { padding: clamp(22px, 4vw, 34px); }

        .errors {
            margin-bottom: 22px;
            padding: 13px 16px;
            border: 1px solid #efc5c5;
            border-radius: 11px;
            color: #8e3232;
            background: #fff7f7;
            font-size: 12px;
        }
        .errors ul { margin: 6px 0 0; padding-left: 18px; line-height: 1.6; }

        .section-heading { margin-bottom: 23px; }
        .section-heading h2 { margin: 0; color: var(--navy); font-size: 15px; }
        .section-heading p { margin: 5px 0 0; color: var(--muted); font-size: 12px; }

        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 19px 20px; }
        .field { min-width: 0; }
        .field-full { grid-column: 1 / -1; }

        .field label { display: block; margin-bottom: 8px; color: #34465d; font-size: 12px; font-weight: 700; }
        .required { color: #b3842f; }

        .field input, .field select, .field textarea {
            display: block;
            width: 100%;
            min-height: 45px;
            padding: 10px 12px;
            border: 1px solid #d8e0e9;
            border-radius: 9px;
            outline: none;
            color: var(--ink);
            background: white;
            font-size: 13px;
        }

        .field textarea { min-height: 100px; resize: vertical; }
        .field input:focus, .field select:focus, .field textarea:focus {
            border-color: #6489b1;
            box-shadow: 0 0 0 3px rgb(36 86 138 / 10%);
        }
        .field input[aria-invalid="true"], .field select[aria-invalid="true"], .field textarea[aria-invalid="true"] {
            border-color: #c86666;
        }
        .field-error { margin: 7px 0 0; color: var(--red); font-size: 11px; }

        .footer {
            justify-content: space-between;
            gap: 16px;
            margin-top: 27px;
            padding-top: 21px;
            border-top: 1px solid var(--line);
        }
        .note { color: #8793a1; font-size: 11px; line-height: 1.5; }
        .actions { gap: 9px; }

        .button-primary {
            border-color: transparent;
            color: white;
            background: linear-gradient(135deg, #285b91, #173c68);
            box-shadow: 0 7px 14px rgb(23 60 104 / 18%);
        }
        .button-primary:hover { transform: translateY(-1px); }

        @media (max-width: 760px) {
            body { padding: 24px 14px 40px; }
            .topbar { align-items: flex-start; flex-direction: column; }
            .nav-links { width: 100%; overflow-x: auto; }
            .grid { grid-template-columns: 1fr; gap: 16px; }
            .field-full { grid-column: auto; }
            .footer { align-items: stretch; flex-direction: column; }
            .actions .button { flex: 1; }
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

        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <a href="{{ route('egresos.index') }}">Egresos</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Nuevo registro</span>
        </nav>

        <main>
            <h1>Registrar egreso</h1>
            <p class="intro">Registra los gastos de la iglesia y conserva los detalles para su consulta posterior.</p>

            <section class="card">
                <div class="accent" aria-hidden="true"></div>

                <div class="content">
                    @if ($errors->any())
                        <div class="errors" role="alert">
                            <strong>Revisa estos datos:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="section-heading">
                        <h2>Información del egreso</h2>
                        <p>Completa los datos del movimiento. Los campos con <span class="required">*</span> son obligatorios.</p>
                    </div>

                    <form action="{{ route('egresos.store') }}" method="POST">
                        @csrf

                        <div class="grid">
                            <div class="field">
                                <label for="fecha">Fecha <span class="required">*</span></label>
                                <input
                                    type="date"
                                    id="fecha"
                                    name="fecha"
                                    value="{{ old('fecha', now()->toDateString()) }}"
                                    required
                                    @error('fecha') aria-invalid="true" @enderror
                                >
                                @error('fecha') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field">
                                <label for="categoria">Categoría <span class="required">*</span></label>
                                <input
                                    type="text"
                                    id="categoria"
                                    name="categoria"
                                    value="{{ old('categoria') }}"
                                    maxlength="80"
                                    pattern="[\p{L} ]+"
                                    title="Usa solo letras y espacios"
                                    placeholder="Ej. Servicios, materiales"
                                    required
                                    @error('categoria') aria-invalid="true" @enderror
                                >
                                @error('categoria') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field">
                                <label for="monto">Monto (L) <span class="required">*</span></label>
                                <input
                                    type="number"
                                    id="monto"
                                    name="monto"
                                    value="{{ old('monto') }}"
                                    min="0.01"
                                    max="9999999999.99"
                                    step="0.01"
                                    placeholder="0.00"
                                    inputmode="decimal"
                                    required
                                    @error('monto') aria-invalid="true" @enderror
                                >
                                @error('monto') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field">
                                <label for="metodo_pago">Método de pago <span class="required">*</span></label>
                                <select id="metodo_pago" name="metodo_pago" required @error('metodo_pago') aria-invalid="true" @enderror>
                                    <option value="">Selecciona un método</option>
                                    <option value="efectivo" @selected(old('metodo_pago') === 'efectivo')>Efectivo</option>
                                    <option value="transferencia" @selected(old('metodo_pago') === 'transferencia')>Transferencia</option>
                                    <option value="deposito" @selected(old('metodo_pago') === 'deposito')>Depósito</option>
                                    <option value="cheque" @selected(old('metodo_pago') === 'cheque')>Cheque</option>
                                </select>
                                @error('metodo_pago') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field">
                                <label for="beneficiario">Beneficiario <span style="color: #8793a1;">(opcional)</span></label>
                                <input
                                    type="text"
                                    id="beneficiario"
                                    name="beneficiario"
                                    value="{{ old('beneficiario') }}"
                                    maxlength="150"
                                    pattern="[\p{L} ]+"
                                    title="Usa solo letras y espacios"
                                    placeholder="Persona o proveedor"
                                    @error('beneficiario') aria-invalid="true" @enderror
                                >
                                @error('beneficiario') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field">
                                <label for="referencia">Referencia <span style="color: #8793a1;">(opcional)</span></label>
                                <input
                                    type="text"
                                    id="referencia"
                                    name="referencia"
                                    value="{{ old('referencia') }}"
                                    maxlength="100"
                                    placeholder="Número de recibo"
                                    @error('referencia') aria-invalid="true" @enderror
                                >
                                @error('referencia') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field field-full">
                                <label for="descripcion">Descripción <span class="required">*</span></label>
                                <textarea
                                    id="descripcion"
                                    name="descripcion"
                                    maxlength="500"
                                    placeholder="Describe el motivo del gasto"
                                    required
                                    @error('descripcion') aria-invalid="true" @enderror
                                >{{ old('descripcion') }}</textarea>
                                @error('descripcion') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="footer">
                            <p class="note">El usuario que registra el movimiento quedará asociado al egreso.</p>
                            <div class="actions">
                                <a class="button button-secondary" href="{{ route('egresos.index') }}">Cancelar</a>
                                <button class="button button-primary" type="submit">Guardar egreso</button>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </div>
</body>
</html>

