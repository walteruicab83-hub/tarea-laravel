@extends('app.master')

@section('contenido')

@section('titulo')
Jugadores
@endsection




<div class="col-md-12">
<a class ="btn btn-info" href="{{ route ('jugador.formulario') }}">Agregar</a>
<form action="{{ route('logout') }}" method="POST" style="display:inline;">
    @csrf
    <button type="submit" class="btn btn-info">Cerrar Sesión</button>
</form>


<table class ="table">
    <tr>
        <td>Id</td>
        <td>Nombre</td>
        <td>Edad</td>
        <td>Puntos</td>
        <td>Tipo</td>
        <td>foto</td>
    </tr>
    @foreach ($lista as $elemento )
    <tr>
        <td>{{ $elemento -> id }}</td>
        <td><a href="{{ route ('jugador.formulario',$elemento -> id) }}">{{ $elemento -> nombre }}</a></td>
        <td>{{ $elemento -> edad }}</td>
        <td>{{ $elemento -> puntos }}</td>
        <td>{{ $elemento -> tipo_nombre }}</td>
        <td>
                @if ($elemento->foto)
                    <img width="80" src="{{ route('jugador.foto', ['foto' => $elemento->foto]) }}">
                @endif
            </td>

    </tr>
    @endforeach
  </table>
  </div>
@endsection


