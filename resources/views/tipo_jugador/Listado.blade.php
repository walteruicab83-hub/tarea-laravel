@extends('app.master')

@section('contenido')

@section('titulo')
Tipo Jugador
@endsection

<div class="col-md-12">

    <a class="btn btn-info" href="{{ route('tipo_jugador.formulario') }}">Agregar</a>

    
    
        <table class="table">
            
                <tr>
                    <th>Id</th>
                    <th>nombre</th>
 
                </tr>
            
        
                @foreach ($lista as $elemento)
                <tr>
                    <td>{{ $elemento->id }}</td>
                    <td><a href="{{ route('tipo_jugador.formulario', $elemento->id) }}">{{ $elemento->nombre }}</a></td>
            
                </tr>
                @endforeach
            
        </table>   
    </div>
</div>
@endsection
