<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#10233f">
    <title>Iniciar sesión | Fuente de Bendición</title>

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
            --danger: #a33b3b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            display: grid;
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            place-items: center;
            color: var(--ink);
            background:
                radial-gradient(ellipse at 90% 0%, rgb(201 166 91 / 12%), transparent 32rem),
                var(--canvas);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .login-card {
            width: min(100%, 440px);
            overflow: hidden;
            border: 1px solid rgb(220 228 238 / 90%);
            border-radius: 20px;
            background: white;
            box-shadow: 0 22px 60px rgb(16 35 63 / 10%);
        }

        .card-accent {
            height: 4px;
            background: linear-gradient(90deg, var(--gold), #e4cb8e 44%, #edf1f6 100%);
        }

        .content {
            padding: 34px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 36px;
        }

        .brand-mark {
            display: grid;
            flex: 0 0 46px;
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
            font-size: 29px;
            letter-spacing: -.045em;
        }

        .intro {
            margin: 9px 0 26px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            color: #34465d;
            font-size: 12px;
            font-weight: 700;
        }

        .field input {
            display: block;
            width: 100%;
            min-height: 47px;
            padding: 0 13px;
            border: 1px solid #d8e0e9;
            border-radius: 10px;
            outline: none;
            color: var(--ink);
            background: white;
            font: inherit;
            font-size: 13px;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .field input::placeholder {
            color: #a5afbc;
        }

        .field input:focus {
            border-color: #6489b1;
            box-shadow: 0 0 0 4px rgb(36 86 138 / 11%);
        }

        .field input[aria-invalid="true"] {
            border-color: #c86666;
        }

        .field-error {
            margin: 7px 0 0;
            color: var(--danger);
            font-size: 12px;
        }

        .form-error {
            margin-bottom: 19px;
            padding: 13px 15px;
            border: 1px solid #efc5c5;
            border-radius: 11px;
            color: #8e3232;
            background: #fff7f7;
            font-size: 12px;
            line-height: 1.5;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 3px 0 22px;
            color: #526176;
            font-size: 12px;
            cursor: pointer;
        }

        .remember input {
            width: 16px;
            height: 16px;
            margin: 0;
            accent-color: var(--blue);
        }

        .button-primary {
            display: inline-flex;
            width: 100%;
            min-height: 46px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 0;
            border-radius: 10px;
            color: white;
            background: linear-gradient(135deg, #285b91, #173c68);
            box-shadow: 0 7px 14px rgb(23 60 104 / 18%);
            font: inherit;
            font-size: 13px;
            font-weight: 750;
            cursor: pointer;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .button-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 18px rgb(23 60 104 / 25%);
        }

        .security-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin: 21px 0 0;
            color: #8793a1;
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .content {
                padding: 27px 22px;
            }

            .brand {
                margin-bottom: 30px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>
    <main class="login-card">
        <div class="card-accent" aria-hidden="true"></div>

        <div class="content">
            <header class="brand" aria-label="Iglesia Fuente de Bendición">
                <div class="brand-mark" aria-hidden="true">FB</div>
                <div>
                    <p class="brand-name">Iglesia Fuente de Bendición</p>
                    <p class="brand-caption">Administración financiera</p>
                </div>
            </header>

            <p class="eyebrow">Acceso al sistema</p>
            <h1>Iniciar sesión</h1>
            <p class="intro">
                Ingresa con tu cuenta para administrar la información de la iglesia.
            </p>

            @if (session('status'))
                <div class="form-error" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="form-error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="email">Correo electrónico</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        placeholder="nombre@correo.com"
                        required
                        autofocus
                        @error('email') aria-invalid="true" @enderror
                    >
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        placeholder="Escribe tu contraseña"
                        required
                        @error('password') aria-invalid="true" @enderror
                    >
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <label class="remember" for="remember">
                    <input type="checkbox" id="remember" name="remember" value="1">
                    Mantener mi sesión iniciada
                </label>

                <button class="button-primary" type="submit">
                    Entrar al sistema
                    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 20 20" fill="none">
                        <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </form>

            <p class="security-note">
                Tus credenciales se usan para proteger el acceso al sistema.
            </p>
        </div>
    </main>
</body>
</html>