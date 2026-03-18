@extends('app.master')

@section('titulo')
    {{ $operacion }} Tesoro
@endsection

@section('contenido')
<div class="col-md-12">

<form method="POST" action="{{ route('tesoro.save') }}" enctype="multipart/form-data">
    @csrf

    
    <input type="hidden" name="id" value="{{ $tesoro->id ?? '' }}">

   
    <div class="form-group">
        <label>Nombre</label>
        <input type="text" class="form-control" name="nombre"
            value="{{ old('nombre', $tesoro->nombre ?? '') }}">
    </div>

    
    <div class="form-group">
        <label>Foto</label>
        <input type="file" name="foto" class="form-control">

        @if(!empty($tesoro->foto))
            <img src="{{ asset('tesoros/' . $tesoro->foto) }}"
                 width="150" class="mt-2">
        @endif
    </div>

    
    <div class="form-group">
        <label>Nivel</label>
        <input type="text" class="form-control" name="nivel"
            value="{{ old('nivel', $tesoro->nivel ?? '') }}">
    </div>

    
    <input class="btn btn-info" type="submit" name="operacion" value="{{ $operacion }}">

    @if ($operacion === 'Modificar')
        <input class="btn btn-danger" type="submit" name="operacion" value="Eliminar">
    @endif

</form>

</div>
@endsection
