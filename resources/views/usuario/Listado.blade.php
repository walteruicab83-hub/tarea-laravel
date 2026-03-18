@extends('app.master')

@section('titulo')
usuarios
@endsection

@section('contenido')



<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="{{ asset('bootstrap.min.css') }}">
</head>
<body>
<div class="container">
    <div class="col-md-12">
    <a class="btn btn-info " href="{{ route('usuario.formulario') }}">Agregar</a>

    
    
        <table class="table">
            
                <tr>
                    <th>Id</th>
                    <th>Email</th>
                    <th>Rol</th>
                </tr>
           
        
                @foreach ($lista as $elemento)
                <tr>
                    <td>{{ $elemento->id }}</td>
                    <td><a href="{{ route('usuario.formulario', $elemento->id) }}">{{ $elemento->email }}</a></td>
                    <td>{{ $elemento->idrol }}</td>
                </tr>
                @endforeach
            
        </table>
   
    </div>
</div>
<script src="{{ asset('jquery.slim.min.js') }}"></script>
<script src="{{ asset('bootstrap.bundle.min.js') }}"></script>
</body>
</html>
@endsection
