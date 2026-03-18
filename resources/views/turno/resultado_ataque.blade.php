@extends('app.master')
@section('titulo')
Ya Te ataco el monstruo y este fue el resultado
@endsection
@section('contenido')
<div class="col-md-12">
 {{ $mensaje }}
</div>

@endsection
