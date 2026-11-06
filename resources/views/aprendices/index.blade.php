<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Aprendices</title>
</head>
<body>
    <h1>Listado de aprendices</h1>
 
    @if (session('ok'))
        <p style="color: green;">{{ session('ok') }}</p>
    @endif
 
    <p><a href="{{ route('aprendices.create') }}">Nuevo aprendiz</a></p>
 
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Documento</th>
                <th>Correo</th>
                <th>Ficha</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($aprendices as $aprendiz)
                <tr>
                    <td>{{ $aprendiz->id }}</td>
                    <td>{{ $aprendiz->nombre }}</td>
                    <td>{{ $aprendiz->documento }}</td>
                    <td>{{ $aprendiz->correo }}</td>
                    <td>{{ $aprendiz->ficha_id ?? 'Sin ficha' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay aprendices registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
 
    {{ $aprendices->links() }}
</body>
</html>
