<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="{{ asset('bootstrap.min.css') }}">
</head>
<body>
<div class="container">
    <form action="{{ route('partidas.save') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $partidas->id }}">
        <input type="hidden" name="operacion" value="{{ $operacion }}">

        <div class="form-group mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ $partidas->nombre }}">
        </div>

        <div class="form-group mb-3">
            <label>Fecha</label>
            <input type="date" name="fecha" class="form-control" value="{{ $partidas->fecha }}">
        </div>

        <div class="form-group mb-3">
            <label>Código</label>
            <input type="text" name="codigo" class="form-control" value="{{ $partidas->codigo }}">
        </div>

        <button type="submit" class="btn btn-primary">{{ $operacion }}</button>

        @if($operacion == 'Modificar')
            <button type="submit" name="operacion" value="Eliminar" class="btn btn-danger">Eliminar</button>
        @endif
    </form>
</div>
</body>
</html>
