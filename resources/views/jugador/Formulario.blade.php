<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="{{ asset('bootstrap.min.css') }}">
</head>
<body>
<div class="container">
<div class="col-md-12">

<form method ='POST' action="{{ route('jugador.save') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $jugador->id ?? ''}}">

    <div class="form-group">
        <label for="exampleInputEmail1">Nombre</label>
        <input type="text" class="form-control" name="nombre" value="{{ old('nombre', $jugador->nombre ?? '')}}">
    </div>

    <div class="form-group">
        <label for="exampleInputEmail1">Edad</label>
        <select name="edad" class="form-control">
            @foreach ( $edades as $edad )
                <option value="{{ $edad -> id }}">{{ $edad -> nombre }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="exampleInputEmail1">Puntos</label>
        <input type="text" class="form-control" name="puntos" value="{{ old('puntos', $jugador ->puntos ?? '')}}">
    </div>

    <div class="form-group">
        <label for="exampleInputEmail1">Tipo</label>
        <select name="tipo" class="form-control">
            @foreach ( $tipos as $tipo )
                <option value="{{ $tipo -> id }}">{{ $tipo ->nombre }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="exampleInputEmail1">Foto</label>
        <input type="file" name="foto" class="form-control">
    </div>

    <input class="btn btn-info" type="submit" name="operacion" value="{{ $operacion }}">
    @if ($operacion === 'Modificar')
        <input class="btn btn-danger" type="submit" name="operacion" value="Eliminar">
    @endif
</form>
</div>
</div>
<script src="{{ asset('jquery.slim.min.js') }}"></script>
<script src="{{ asset('bootstrap.bundle.min.js') }}"></script>
</body>
</html>