@extends('app.master')
@section('titulo')
Unente a la partida

@endsection
@section('contenido')


<div class="col-md-12">
    <form action="{{ route('unir_partida') }}" method="POST">
        @csrf
        <div class="form-group mb-3">
            <label>Código</label>
            <input type="text" name="codigo" class="form-control" value="">
        </div>
        <div class="form-group mb-3">
            <label for="exampleInputEmail1">Personaje</label>
            <select class="form-control" name="idpersonaje">
                @foreach ($personaje as $personajes )
                <option value="{{ $personajes->id }}">{{ $personajes->nombre }} ({{ $personajes->objetivo }})</option>
                
                @endforeach
            </select>
            
        </div>

        <input type="submit" class="btn btn-primary" name='operacion' value="Unir">
    </form>
</div>
@endsection
