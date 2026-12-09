<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#10233f">
    <title>Nuevo miembro | Fuente de Bendición</title>

    <style>
        :root {
            color-scheme: light;
            --navy: #10233f;
            --navy-soft: #17365d;
            --blue: #24568a;
            --gold: #c9a65b;
            --ink: #1c2b3d;
            --muted: #728095;
            --line: #e1e7ef;
            --canvas: #f2f5f9;
            --white: #fff;
            --danger: #a33b3b;
            --shadow: 0 22px 60px rgb(16 35 63 / 9%);
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 42px 24px 64px;
            color: var(--ink);
            background:
                radial-gradient(ellipse at 90% 0%, rgb(201 166 91 / 12%), transparent 32rem),
                var(--canvas);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        button, input { font: inherit; }

        .page-shell { width: min(100%, 1040px); margin: 0 auto; }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 34px;
        }

        .brand { display: flex; align-items: center; gap: 13px; }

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

        .brand-name { margin: 0; color: var(--navy); font-size: 14px; font-weight: 750; letter-spacing: -.01em; }
        .brand-caption { margin: 4px 0 0; color: var(--muted); font-size: 12px; }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            min-height: 42px;
            padding: 0 14px;
            border: 1px solid var(--line);
            border-radius: 11px;
            color: var(--navy-soft);
            background: rgb(255 255 255 / 76%);
            font-size: 13px;
            font-weight: 650;
            text-decoration: none;
            transition: border-color .18s ease, background .18s ease, transform .18s ease;
        }

        .back-link:hover { transform: translateY(-1px); border-color: #bdcadd; background: var(--white); }

        .breadcrumb { display: flex; align-items: center; gap: 9px; margin-bottom: 13px; color: var(--muted); font-size: 12px; }
        .breadcrumb a { color: var(--blue); text-decoration: none; }
        .breadcrumb span[aria-hidden="true"] { color: #a6b0be; }

        .page-heading { margin-bottom: 25px; }
        .page-heading h1 { margin: 0; color: var(--navy); font-size: clamp(28px, 4vw, 37px); letter-spacing: -.045em; line-height: 1.15; }
        .page-heading p { max-width: 610px; margin: 10px 0 0; color: var(--muted); font-size: 14px; line-height: 1.65; }

        .form-card {
            overflow: hidden;
            border: 1px solid rgb(220 228 238 / 90%);
            border-radius: 20px;
            background: var(--white);
            box-shadow: var(--shadow);
        }

        .card-accent { height: 4px; background: linear-gradient(90deg, var(--gold), #e4cb8e 44%, #edf1f6 100%); }
        .form-content { padding: clamp(23px, 4vw, 38px); }

        .section-heading { display: flex; align-items: flex-start; gap: 13px; margin-bottom: 24px; }

        .section-icon {
            display: grid;
            flex: 0 0 40px;
            width: 40px;
            height: 40px;
            place-items: center;
            border-radius: 13px;
            color: var(--blue);
            background: #edf3fa;
        }

        .section-heading h2 { margin: 1px 0 5px; color: var(--navy); font-size: 16px; letter-spacing: -.015em; }
        .section-heading p { margin: 0; color: var(--muted); font-size: 12px; line-height: 1.5; }

        .field-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 19px 22px; }
        .field { min-width: 0; }
        .field label { display: block; margin-bottom: 8px; color: #34465d; font-size: 12px; font-weight: 700; }
        .required { color: #b3842f; }

        .field input {
            display: block;
            width: 100%;
            min-height: 48px;
            padding: 0 14px;
            border: 1px solid #d8e0e9;
            border-radius: 10px;
            outline: none;
            color: var(--ink);
            background: #fff;
            font-size: 14px;
            transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
        }

        .field input::placeholder { color: #a5afbc; }
        .field input:hover { border-color: #bdcad9; }
        .field input:focus { border-color: #6489b1; box-shadow: 0 0 0 4px rgb(36 86 138 / 11%); }
        .field input[aria-invalid="true"] { border-color: #c86666; }
        .field-error { margin: 7px 0 0; color: var(--danger); font-size: 12px; }

        .field-hint { margin: 7px 0 0; color: #8a96a5; font-size: 11px; }
        .divider { height: 1px; margin: 31px 0 27px; border: 0; background: var(--line); }

        .commitments-heading { margin-bottom: 14px; }
        .commitments-heading h2 { margin: 0; color: var(--navy); font-size: 14px; }
        .commitments-heading p { margin: 5px 0 0; color: var(--muted); font-size: 12px; }

        .commitments { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }

        .commitment {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            min-height: 74px;
            padding: 15px 14px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #fbfcfe;
            cursor: pointer;
            transition: border-color .18s ease, background .18s ease, box-shadow .18s ease;
        }

        .commitment:has(input:checked) { border-color: #adc2da; background: #f1f6fb; box-shadow: inset 0 0 0 1px rgb(36 86 138 / 7%); }
        .commitment input { width: 17px; height: 17px; margin: 1px 0 0; accent-color: var(--blue); }
        .commitment-title { display: block; color: #2d4057; font-size: 12px; font-weight: 700; }
        .commitment-detail { display: block; margin-top: 4px; color: #8491a0; font-size: 11px; line-height: 1.35; }

        .form-errors {
            margin-bottom: 25px;
            padding: 15px 18px;
            border: 1px solid #efc5c5;
            border-radius: 12px;
            color: #8e3232;
            background: #fff7f7;
            font-size: 13px;
        }

        .form-errors strong { display: block; margin-bottom: 7px; }
        .form-errors ul { margin: 0; padding-left: 19px; line-height: 1.6; }

        .form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-top: 30px;
            padding-top: 23px;
            border-top: 1px solid var(--line);
        }

        .privacy-note { display: flex; align-items: center; gap: 8px; color: #8793a1; font-size: 11px; line-height: 1.5; }
        .actions { display: flex; align-items: center; gap: 10px; }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 46px;
            padding: 0 18px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
        }

        .button:hover { transform: translateY(-1px); }
        .button-secondary { border-color: #d5deea; color: #40536b; background: white; }
        .button-secondary:hover { background: #f8fafc; }
        .button-primary { color: white; background: linear-gradient(135deg, #285b91, #173c68); box-shadow: 0 7px 14px rgb(23 60 104 / 19%); }
        .button-primary:hover { box-shadow: 0 10px 18px rgb(23 60 104 / 25%); }

        @media (max-width: 680px) {
            body { padding: 25px 15px 40px; }
            .topbar { margin-bottom: 26px; }
            .brand-mark { width: 41px; height: 41px; border-radius: 13px; }
            .brand-name { font-size: 12px; }
            .back-link { min-height: 40px; padding: 0 11px; font-size: 12px; }
            .field-grid { grid-template-columns: 1fr; gap: 17px; }
            .commitments { grid-template-columns: 1fr; gap: 9px; }
            .commitment { min-height: 64px; }
            .form-footer { align-items: stretch; flex-direction: column; }
            .actions { width: 100%; }
            .actions .button { flex: 1; }
            .privacy-note { order: 1; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <header class="topbar">
            <div class="brand" aria-label="Iglesia Fuente de Bendición">
                <div class="brand-mark" aria-hidden="true">FB</div>
                <div>
                    <p class="brand-name">Iglesia Fuente de Bendición</p>
                    <p class="brand-caption">Administración financiera</p>
                </div>
            </div>

            <a class="back-link" href="{{ route('miembros.index') }}">
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 20 20" fill="none">
                    <path d="M12.5 4.5 7 10l5.5 5.5M7.5 10H17" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Volver a miembros
            </a>
        </header>

        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <a href="{{ route('miembros.index') }}">Miembros</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Nuevo miembro</span>
        </nav>

        <div class="page-heading">
            <h1>Registrar miembro</h1>
            <p>Agrega a una persona a la comunidad y registra sus datos de contacto y compromisos para mantener la información organizada.</p>
        </div>

        <main class="form-card">
            <div class="card-accent" aria-hidden="true"></div>
            <div class="form-content">
                @if ($errors->any())
                    <div class="form-errors" role="alert" aria-live="polite">
                        <strong>Revisa la información antes de continuar:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="section-heading">
                    <div class="section-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                            <path d="M16 20v-1.6a3.4 3.4 0 0 0-3.4-3.4H6.4A3.4 3.4 0 0 0 3 18.4V20m16 0v-1.6a3.4 3.4 0 0 0-2.4-3.25M14 4.2a3.4 3.4 0 0 1 0 6.6M9.5 11a3.4 3.4 0 1 0 0-6.8 3.4 3.4 0 0 0 0 6.8Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div>
                        <h2>Información personal</h2>
                        <p>Los campos marcados con <span class="required">*</span> son obligatorios.</p>
                    </div>
                </div>

                <form action="{{ route('miembros.store') }}" method="POST">
                    @csrf

                    <div class="field-grid">
                        <div class="field">
                            <label for="nombres">Nombres <span class="required">*</span></label>
                            <input
                                type="text"
                                id="nombres"
                                name="nombres"
                                value="{{ old('nombres') }}"
                                maxlength="100"
                                pattern="[\p{L} ]+"
                                title="Usa solo letras y espacios"
                                autocomplete="given-name"
                                placeholder="Ej. Ana Lucía"
                                @error('nombres') aria-invalid="true" @enderror
                                required
                            >
                            @error('nombres') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="field">
                            <label for="apellidos">Apellidos <span class="required">*</span></label>
                            <input
                                type="text"
                                id="apellidos"
                                name="apellidos"
                                value="{{ old('apellidos') }}"
                                maxlength="100"
                                pattern="[\p{L} ]+"
                                title="Usa solo letras y espacios"
                                autocomplete="family-name"
                                placeholder="Ej. Mejía"
                                @error('apellidos') aria-invalid="true" @enderror
                                required
                            >
                            @error('apellidos') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="field">
                            <label for="telefono">Teléfono</label>
                            <input
                                type="tel"
                                id="telefono"
                                name="telefono"
                                value="{{ old('telefono') }}"
                                maxlength="15"
                                minlength="8"
                                pattern="[0-9]{8,15}"
                                autocomplete="tel"
                                inputmode="numeric"
                                placeholder="Ej. 98761020"
                                @error('telefono') aria-invalid="true" @enderror
                            >
                            <p class="field-hint">Puedes dejar este dato en blanco.</p>
                            @error('telefono') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="field">
                            <label for="fecha_ingreso">Fecha de ingreso <span class="required">*</span></label>
                            <input
                                type="date"
                                id="fecha_ingreso"
                                name="fecha_ingreso"
                                value="{{ old('fecha_ingreso', now()->toDateString()) }}"
                                @error('fecha_ingreso') aria-invalid="true" @enderror
                                required
                            >
                            @error('fecha_ingreso') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <hr class="divider">

                    <div class="commitments-heading">
                        <h2>Compromisos que reporta</h2>
                        <p>Selecciona los que correspondan. Esta sección es opcional.</p>
                    </div>

                    <div class="commitments">
                        <label class="commitment" for="tiene_ingreso_mensual">
                            <input
                                type="checkbox"
                                id="tiene_ingreso_mensual"
                                name="tiene_ingreso_mensual"
                                value="1"
                                @checked(old('tiene_ingreso_mensual'))
                            >
                            <span>
                                <span class="commitment-title">Ingreso mensual</span>
                                <span class="commitment-detail">Reporta un ingreso recurrente</span>
                            </span>
                        </label>

                        <label class="commitment" for="tiene_negocio">
                            <input
                                type="checkbox"
                                id="tiene_negocio"
                                name="tiene_negocio"
                                value="1"
                                @checked(old('tiene_negocio'))
                            >
                            <span>
                                <span class="commitment-title">Negocio</span>
                                <span class="commitment-detail">Cuenta con un negocio propio</span>
                            </span>
                        </label>

                        <label class="commitment" for="tiene_pacto">
                            <input
                                type="checkbox"
                                id="tiene_pacto"
                                name="tiene_pacto"
                                value="1"
                                @checked(old('tiene_pacto'))
                            >
                            <span>
                                <span class="commitment-title">Pacto</span>
                                <span class="commitment-detail">Ha establecido un pacto</span>
                            </span>
                        </label>
                    </div>

                    <div class="form-footer">
                        <div class="privacy-note">
                            <svg aria-hidden="true" width="15" height="15" viewBox="0 0 20 20" fill="none">
                                <path d="M10 2.5 4 5v4.3c0 3.7 2.5 6.7 6 8.2 3.5-1.5 6-4.5 6-8.2V5l-6-2.5Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round" />
                                <path d="m7.5 9.8 1.7 1.7 3.5-3.6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Los datos se guardarán en el registro de miembros de la iglesia.
                        </div>

                        <div class="actions">
                            <a class="button button-secondary" href="{{ route('miembros.index') }}">Cancelar</a>
                            <button class="button button-primary" type="submit">
                                Guardar miembro
                                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 20 20" fill="none">
                                    <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>


