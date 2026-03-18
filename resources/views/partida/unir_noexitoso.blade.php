@extends('app.master')
@section('titulo')
Hubo un error al Unirse

@endsection
@section('contenido')


<div class="col-md-12">
    {{ $mensaje }}
</div>
@endsection
