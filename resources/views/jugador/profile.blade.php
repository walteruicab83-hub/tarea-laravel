@extends('app.master')

@section('contenido')
<div class="col-md-12">

     <div class="card">
        <div class="card-header">
          <h3 class="card-title">hola Nombre del jugador</h3>
          
          <div class="card-tools">
            <a class ="btn btn-info" href="{{ route("partida.formulario") }}">crear partida</a>
            <a class ="btn btn-warning" href="{{ route("partida.formulario_unir") }}">Unir Partida</a>
            <button type="button" class="btn btn-tool" data-card-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fas fa-times"></i></button>
          </div>
        </div>
        <div class="card-body">
          <table class="table">
            <tr>
              <td>Nombre</td>
              <td>Puntos</td>
              <td>Personaje</td>
              <td>Jugador turno</td>
              <td>Turno Actual</td>
              <td>Status</td>
            </tr>
            @foreach ($partidas as $partida )
            <tr>
            <td>{{ $partida->nombre }}</td>
            <td>{{ $partida->puntos }}</td>
            <td>{{ $partida->personaje }}</td>
            <td>{{ $partida->turno_actual}}</td>
            <td>
              @if($partida->jugador_turno)
                    <img width="40" src="{{ asset('fotos/' . $partida->jugador_foto) }}" class="img-responsive" alt="foto">
                    {{ $partida->jugador_turno }}
                @endif

            </td>
            
            <td>
              @if ($partida->status==0)
              <form action="{{ route('iniciar') }}" method="post">
              @csrf
              <input type="hidden" name="idpartida" value="{{ $partida->idpartida }}">
              <button type="submit" class="btn btn-info">Iniciar Partida</button>
              </form>
              @else

              @if ($partida->status==1)
              <form action="{{ route('iniciar_turno') }}" method="post">
              @csrf
              <input type="hidden" name="idpartida" value="{{ $partida->idpartida }}">
              <button type="submit" class="btn btn-success">Jugar</button>
              </form>
              
              <a href="{{ route('partida.detalle', ['id' => $partida->idpartida]) }}" 
               class="btn btn-primary btn-sm mt-1">
                Detalle
                </a>
                 @elseif ($partida->status==2)
               La partida ya terminó
               <a href="{{ route('partida.detalle', ['id' => $partida->idpartida]) }}" 
              class="btn btn-primary btn-sm mt-1">
               Detalle
               </a>


              
              @else
              la partida ya termino
              @endif
               @endif
            </td>
           </tr>
            @endforeach
          </table>
        </div>
        <!-- /.card-body -->
        <div class="card-footer">
          Footer
        </div>
        <!-- /.card-footer-->
      </div>
</div>

@endsection