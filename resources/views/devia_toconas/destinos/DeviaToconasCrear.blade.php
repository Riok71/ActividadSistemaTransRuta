<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar destino</title>
</head>
<body>

    <h1>Registro de destinos</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('devia_toconas.destinos.guardar') }}" method="POST">
        @csrf

        <label for="ciudad">Ciudad:</label>
        <input
            type="text"
            id="ciudad"
            name="ciudad"
            value="{{ old('ciudad') }}"
            required
        >

        <br><br>

        <label for="descripcion">Descripción:</label>
        <textarea
            id="descripcion"
            name="descripcion"
            required
        >{{ old('descripcion') }}</textarea>

        <br><br>

        <button type="submit">Registrar destino</button>
    </form>

</body>
</html>