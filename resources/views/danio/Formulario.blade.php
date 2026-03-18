@extends('app.master')

@section('titulo')
    {{ $operacion }} Daño
@endsection

@section('contenido')
<div class="col-md-12">

<form method="POST" action="{{ route('danio.save') }}">
    @csrf

    <input type="hidden" name="id" value="{{ $danio->id ?? '' }}">

    <div class="form-group">
        <label>ID Monstruo</label>
        <input type="number" class="form-control" name="idmonstruo"
            value="{{ old('idmonstruo', $danio->idmonstruo ?? '') }}">
    </div>

    <div class="form-group">
        <label>ID Personaje</label>
        <input type="number" class="form-control" name="idpersonaje"
            value="{{ old('idpersonaje', $danio->idpersonaje ?? '') }}">
    </div>

    <div class="form-group">
        <label>Valor</label>
        <input type="number" class="form-control" name="valor"
            value="{{ old('cantidad', $danio->valor ?? '') }}">
    </div>

    <input class="btn btn-info" type="submit" name="operacion" value="{{ $operacion }}">

    @if ($operacion === 'Modificar')
        <input class="btn btn-danger" type="submit" name="ope
