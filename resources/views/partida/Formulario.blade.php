@extends('app.master')
@section('titulo')
Partida

@endsection
@section('contenido')


<div class="col-md-12">
    <form action="{{ route('partida.save') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $partida->id }}">
        <input type="hidden" name="operacion" value="{{ $operacion }}">

        <div class="form-group mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ $partida->nombre }}">
        </div>
        <div class="form-group mb-3">
            <label>Código</label>
            <input type="text" name="codigo" class="form-control" value="{{ $partida->codigo }}">
        </div>
        
         <label for="exampleInputEmail1">Personaje</label>
            <select class="form-control" name="idpersonaje">
                @foreach ($personaje as $personajes )
                <option value="{{ $personajes->id }}">{{ $personajes->nombre }} ({{ $personajes->objetivo }})</option>
                
                @endforeach
            </select>

        <button type="submit" class="btn btn-primary">{{ $operacion }}</button>

        @if($operacion == 'Modificar')
            <button type="submit" name="operacion" value="Eliminar" class="btn btn-danger">Eliminar</button>
        @endif
    </form>
</div>
@endsection
