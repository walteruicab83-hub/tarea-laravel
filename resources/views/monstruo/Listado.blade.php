@extends('app.master')

@section('titulo')
Monstruo
@endsection

@section('contenido')
<div class="col-md-12">
    <a class="btn btn-info" href="{{ route('monstruo.formulario') }}">Agregar</a>
    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
        @csrf
    </form>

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
                <a href="{{ route('monstruo.formulario', $elemento->id) }}">
                    {{ $elemento->nombre }}
                </a>
            </td>
            <td>
               @if($elemento->foto)
                       <img width="80" src="{{ asset('fotos/' . $elemento->foto) }}" class="img-responsive" alt="foto">

                    @endif
            </td>
            <td>{{ $elemento->nivel }}</td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
