@extends('app.master')

@section('titulo')
Tesoro
@endsection

@section('contenido')
<div class="col-md-12">
    <a class="btn btn-info" href="{{ route('tesoro.formulario') }}">Agregar</a>

    <table class="table">
        <tr>
            <td>Id</td>
            <td>Nombre</td>
            <td>Foto</td>
            <td>Nivel</td>
        </tr>

        @foreach ($lista as $elemento)
        <tr>
            <td>{{ $elemento->id }}</td>

            <td>
                <a href="{{ route('tesoro.formulario', $elemento->id) }}">
                    {{ $elemento->nombre }}
                </a>
            </td>

            <td>
                @if ($elemento->foto)
                    <img width="80"
                         src="{{ asset('tesoros/' . $elemento->foto) }}"
                         class="img-responsive"
                         alt="foto">
                @endif
            </td>

            <td>{{ $elemento->nivel }}</td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
