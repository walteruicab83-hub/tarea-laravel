@extends('app.master')
@section('titulo')
Has Fallado En el ataque
@endsection
@section('contenido')
<div class="col-md-12">
  Preparate para el ataque del  mounstruo
  <form action="{{ route('ataque_monstruo') }}" method="POST">
  @csrf
  <input type="hidden" name="idturno" value="{{ $idturno }}">
  <button type="submit"class="btn btn-danger">Ataque Del mounstruo!!!</button>
  </form>
</div>

@endsection
