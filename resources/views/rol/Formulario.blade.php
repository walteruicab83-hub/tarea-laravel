@extends('app.master')
@section('contenido')
@section('titulo')
roles
@endsection
 <div class="col-md-12">
<form method ='POST'action="{{ route('rol.save') }}" >
   @csrf 
   <input type="hidden"  name="id"  value="{{  $rol->id ?? ''}}">
    <div class="form-group">
    <label for="exampleInputEmail1">Nombre</label>
    <input type="text" class="form-control" name="nombre"  value="{{ old('nombre', $rol->nombre ?? '')}}">
    </div>
 
  <input class="btn btn-info" type="submit" name="operacion" value="{{ $operacion }}">
  @if ($operacion === 'Modificar')
  <input class="btn btn-danger"  type="submit" name="operacion" value="Eliminar">
  @endif
</form>
</div>
@endsection
