<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar miembro | Fuente de Bendición</title>

    <style>
        body {
            margin: 0;
            padding: 32px;
            font-family: Arial, sans-serif;
            color: #243746;
            background: #f4f7f9;
        }

        main {
            max-width: 700px;
            margin: 0 auto;
            padding: 24px;
            background: white;
            border-radius: 8px;
        }

        h1 { color: #183b56; }

        label {
            display: block;
            margin: 16px 0 6px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="date"] {
            box-sizing: border-box;
            width: 100%;
            padding: 10px;
            border: 1px solid #b8c5ce;
            border-radius: 4px;
        }

        .opcion {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 14px 0;
        }

        .opcion label { margin: 0; }

        button {
            margin-top: 16px;
            padding: 10px 16px;
            border: 0;
            border-radius: 4px;
            color: white;
            background: #244a64;
            cursor: pointer;
        }

        .errores { color: #a12622; }
    </style>
</head>
<body>
    <main>
        <h1>Editar miembro</h1>

        @if ($errors->any())
            <div class="errores">
                <p>Revisa estos datos:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('miembros.update', $miembro) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="nombres">Nombres</label>
            <input
                type="text"
                id="nombres"
                name="nombres"
                value="{{ old('nombres', $miembro->nombres) }}"
                maxlength="100"
                pattern="[\p{L} ]+"
                title="Usa solo letras y espacios"
                required
            >

            <label for="apellidos">Apellidos</label>
            <input
                type="text"
                id="apellidos"
                name="apellidos"
                value="{{ old('apellidos', $miembro->apellidos) }}"
                maxlength="100"
                pattern="[\p{L} ]+"
                title="Usa solo letras y espacios"
                required
            >

            <label for="telefono">Teléfono</label>
            <input
                type="tel"
                id="telefono"
                name="telefono"
                value="{{ old('telefono', preg_replace('/[^0-9]/', '', (string) $miembro->telefono)) }}"
                maxlength="15"
                minlength="8"
                pattern="[0-9]{8,15}"
                inputmode="numeric"
            >

            <label for="fecha_ingreso">Fecha de ingreso</label>
            <input
                type="date"
                id="fecha_ingreso"
                name="fecha_ingreso"
                value="{{ old('fecha_ingreso', $miembro->fecha_ingreso->format('Y-m-d')) }}"
                required
            >

            <div class="opcion">
                <input
                    type="checkbox"
                    id="tiene_ingreso_mensual"
                    name="tiene_ingreso_mensual"
                    value="1"
                    @checked(old('tiene_ingreso_mensual', $miembro->tiene_ingreso_mensual))
                >
                <label for="tiene_ingreso_mensual">Tiene ingreso mensual</label>
            </div>

            <div class="opcion">
                <input
                    type="checkbox"
                    id="tiene_negocio"
                    name="tiene_negocio"
                    value="1"
                    @checked(old('tiene_negocio', $miembro->tiene_negocio))
                >
                <label for="tiene_negocio">Tiene negocio</label>
            </div>

            <div class="opcion">
                <input
                    type="checkbox"
                    id="tiene_pacto"
                    name="tiene_pacto"
                    value="1"
                    @checked(old('tiene_pacto', $miembro->tiene_pacto))
                >
                <label for="tiene_pacto">Tiene pacto</label>
            </div>

            <button type="submit">Guardar cambios</button>
            <a href="{{ route('miembros.index') }}">Cancelar</a>
        </form>
    </main>
</body>
</html>




