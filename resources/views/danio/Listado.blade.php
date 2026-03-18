@extends('app.master')

@section('titulo')
La tabla de Daño
@endsection

@section('contenido')
<div class="col-md-12">
    <a class="btn btn-info" href="{{ route('danio.formulario') }}">Agregar</a>

    <table class="table">
        <tr>
            <td>Id</td>
            <td>ID Monstruo</td>
            <td>ID Personaje</td>
            <td>Valor</td>
        </tr>

        @foreach ($lista as $elemento)
        <tr>
            <td>{{ $elemento->id }}</td>

            <td>
                <a href="{{ route('danio.formulario', $elemento->id) }}">
                    {{ $elemento->idmonstruo }}
                </a>
            </td>

            <td>{{ $elemento->idpersonaje }}</td>
            <td>{{ $elemento->valor }}</td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
