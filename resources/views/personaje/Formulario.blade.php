@extends('app.master')

@section('titulo')
    {{ $operacion }} Personaje
@endsection

@section('contenido')
<div class="col-md-12">

<form method="POST" action="{{ route('personaje.save') }}" enctype="multipart/form-data">
    @csrf

    
    <input type="hidden" name="id" value="{{ $personaje->id ?? '' }}">

   
    <div class="form-group">
        <label>Nombre</label>
        <input type="text" class="form-control" name="nombre"
            value="{{ old('nombre', $personaje->nombre ?? '') }}">
    </div>

    
    <div class="form-group">
        <label>Foto</label>
        <input type="file" name="foto" class="form-control">

        @if(!empty($personaje->foto))
            <img src="{{ asset('tesoros/' . $personaje->foto) }}"
                 width="150" class="mt-2">
        @endif
    </div>

    
    <div class="form-group">
        <label>Objetivo</label>
        <input type="text" class="form-control" name="objetivo"
            value="{{ old('nivel', $personaje->objetivo ?? '') }}">
    </div>

    
    <input class="btn btn-info" type="submit" name="operacion" value="{{ $operacion }}">

    @if ($operacion === 'Modificar')
        <input class="btn btn-danger" type="submit" name="operacion" value="Eliminar">
    @endif

</form>

</div>
@endsection
