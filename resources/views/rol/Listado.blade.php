@extends('app.master')

@section('contenido')

@section('titulo')
roles
@endsection

<div class="col-md-12">

    <a class="btn btn-info" href="{{ route('rol.formulario') }}">Agregar</a>

    
    
        <table class="table">
            
                <tr>
                    <th>Id</th>
                    <th>nombre</th>
 
                </tr>
            
        
                @foreach ($lista as $elemento)
                <tr>
                    <td>{{ $elemento->id }}</td>
                    <td><a href="{{ route('rol.formulario', $elemento->id) }}">{{ $elemento->nombre }}</a></td>
            
                </tr>
                @endforeach
            
        </table>   
    </div>
</div>
@endsection
