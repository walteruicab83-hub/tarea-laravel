@extends('app.master')

@section('titulo')
Personajes
@endsection

@section('contenido')
<div class="col-md-12">
    <a class="btn btn-info" href="{{ route('personaje.formulario') }}">Agregar</a>

    <table class="table">
        <tr>
            <td>Id</td>
            <td>Nombre</td>
            <td>Foto</td>
            <td>Objetivo</td>
        </tr>

        @foreach ($lista as $elemento)
        <tr>
            <td>{{ $elemento->id }}</td>

            <td>
                <a href="{{ route('personaje.formulario', $elemento->id) }}">
                    {{ $elemento->nombre }}
                </a>
            </td>

            <td>
                @if ($elemento->foto)
                    <img width="80"
                         src="{{ asset('personajes/' . $elemento->foto) }}"
                         class="img-responsive"
                         alt="foto">
                @endif
            </td>

            <td>{{ $elemento->objetivo}}</td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
