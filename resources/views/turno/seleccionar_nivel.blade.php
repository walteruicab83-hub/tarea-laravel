@extends('app.master')
@section('titulo')
Seleccionas un nivel
@endsection
@section('contenido')
<div class="col-md-12">
    <form action="{{ route('iniciar_turno_nivel') }}" method="POST">
        @csrf
            <input type="hidden" name="idpartida" value="{{ $idpartida }}">
            <select class="form-control" name="idnivel">
                <option value="1">nivel 1</option>
                <option value="2">nivel 2</option>
                <option value="3">nivel 3</option>
                <option value="4">nivel 4</option>
                <option value="5">nivel 5</option>
                <option value="6">nivel 6</option>
            </select>
            <button type="submit" class="btn btn-success">Iniciar Turno</button>
     </form>
</div>

@endsection
