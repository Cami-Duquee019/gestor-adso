<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo aprendiz</title>
</head>
<body>
    <h1>Nuevo aprendiz</h1>
 
    @if ($errors->any())
        <div style="color: red;">
            <p>Corrige los siguientes errores:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
 
    <form action="{{ route('aprendices.store') }}" method="POST">
        @csrf
 
        <p>
            <label for="nombre">Nombre</label><br>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}">
        </p>
        <p>
            <label for="documento">Documento</label><br>
            <input type="text" id="documento" name="documento" value="{{ old('documento') }}">
        </p>
        <p>
            <label for="correo">Correo</label><br>
            <input type="email" id="correo" name="correo" value="{{ old('correo') }}">
        </p>
        <p>
            <label for="ficha_id">Ficha (opcional)</label><br>
            <input type="number" id="ficha_id" name="ficha_id" value="{{ old('ficha_id') }}">
        </p>
 
        <button type="submit">Guardar</button>
        <a href="{{ route('aprendices.index') }}">Cancelar</a>
    </form>
</body>
</html>
