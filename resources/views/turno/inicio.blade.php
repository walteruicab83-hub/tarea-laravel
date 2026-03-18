@extends('app.master')
@section('titulo')
Felicidade has Iniciado tu turno

@endsection
@section('contenido')
<div class="col-md-12">
   

Ya has Iniciado tu turno y Peleas contra{{ $enemigo }}<br/>
y necesitamos para garnale{{ $danio }}<br/>
<form action="{{ route('atacar_mounstruo') }}" method="POST">
    @csrf
    <input type="hidden" name="idturno" value="{{ $idturno }}">

<button class="btn btn-success">Tirar dado</button>

</form>
 @if(!empty($monstruo) && !empty($monstruo->foto))
        <img src="{{ asset('fotos/'.$monstruo->foto) }}" width="200" alt="monstruo">
    @endif
</div>


@endsection
