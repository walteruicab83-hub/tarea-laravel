@extends('app.master')
@section('contenido')
@section('titulo')
Tipo Jugador
@endsection
 <div class="col-md-12">
<form method ='POST'action="{{ route('tipo_jugador.save') }}" >
   @csrf 
   <input type="hidden"  name="id"  value="{{  $tipo_jugador->id ?? ''}}">
    <div class="form-group">
    <label for="exampleInputEmail1">Nombre</label>
    <input type="text" class="form-control" name="nombre"  value="{{ old('nombre', $tipo_jugador->nombre ?? '')}}">
    </div>
 
  <input class="btn btn-info" type="submit" name="operacion" value="{{ $operacion }}">
  @if ($operacion === 'Modificar')
  <input class="btn btn-danger"  type="submit" name="operacion" value="Eliminar">
  @endif
</form>
</div>
@endsection
