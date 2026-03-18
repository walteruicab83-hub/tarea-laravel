@extends('app.master')
@section('titulo')
Felicidades has derrotado al enemigo
@endsection
@section('contenido')
<div class="col-md-12">
    Has Ganado{{ $premio }} y vale {{ $puntos }} puntos
</div>
@if ($tesoro->foto)
<img src="{{ asset('tesoros/'.$tesoro->foto) }}" class="img-responsive" alt="foto">
@endif
@endsection
