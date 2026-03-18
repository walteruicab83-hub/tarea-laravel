@extends('app.master')
@section('titulo')
Agregar Monstruo

@endsection
@section('contenido')
<div class="col-md-12">

<form method ='POST' action="{{ route('monstruo.save') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $monstruo->id ?? ''}}">

    <div class="form-group">
        <label for="exampleInputEmail1">Nombre</label>
        <input type="text" class="form-control" name="nombre" value="{{ old('nombre', $monstruo->nombre ?? '')}}">
    </div>

    <div class="form-group">
        <label for="exampleInputEmail1">Foto</label>
        <input type="file" name="foto" class="form-control">
        @if(!empty($monstruo->foto))
            <img src="{{ asset('fotos/'.$monstruo->foto) }}" width="150" class="mt-2">
        @endif
    </div>

    <div class="form-group">
        <label for="exampleInputEmail1">Nivel</label>
        <input type="text" class="form-control" name="nivel" value="{{ old('puntos', $monstruo ->nivel?? '')}}">
    </div>
    <input class="btn btn-info" type="submit" name="operacion" value="{{ $operacion }}">
    @if ($operacion === 'Modificar')
        <input class="btn btn-danger" type="submit" name="operacion" value="Eliminar">
    @endif
</form>
</div>
@endsection

