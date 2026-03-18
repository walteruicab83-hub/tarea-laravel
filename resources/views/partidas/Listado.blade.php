<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">

    <link rel="stylesheet" href="{{ asset('bootstrap.min.css') }}">
</head>
<body>
<div class="container">
    <a class="btn btn-info" href="{{ route('partidas.formulario') }}">Agregar</a>

    <table class="table">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Fecha</th>
                <th>Código</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($lista as $elemento)
            <tr>
                <td>{{ $elemento->id }}</td>
                <td><a href="{{ route('partidas.formulario', $elemento->id) }}">{{ $elemento->nombre }}</a></td>
                <td>{{ $elemento->fecha }}</td>
                <td>{{ $elemento->codigo }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
