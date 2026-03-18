<?php
namespace App\Servicio;
use App\Models\Partida;
use App\Models\PartidaxJugador;
use App\Servicio\ServicioTurno;
use App\Models\Personaje;
use App\Models\Monstruo;




class ServicioPartida{
    //Crear Una Partida
    //entradas
    //Codigo
    //Idjugador
    function crear($nombre,$codigo,$idjugador,$idpersonaje){
        //Objeto generico
        $resultado =new \stdClass();
        //1 crear la partida en la bd
        $partida =new Partida();
        $partida ->nombre =$nombre;
        $partida ->codigo =$codigo;
        $resultado->partida = $partida;
        $partida ->turno_actual =0;
        $partida ->ganador=0;
        $partida ->status =0;
        $partida ->fecha =hoy();
       
        $partida ->save();


        //2 inscribir el usuario en la partida 
        $partidaxjugador =new PartidaxJugador();
        // PARA INSCRIBIR AL USUARIO QUE SE CREO EN LA BASE DE DATOS

        $partidaxjugador->idpartida =$partida->id;
        $partidaxjugador->idjugador =$idjugador;
        $partidaxjugador->puntos=100;
        $partidaxjugador->turno =0;
        $partidaxjugador->status=0;
        $partidaxjugador->idpersonaje = $idpersonaje;
        
        $partidaxjugador->save();
        
        $resultado->idpartida=$partida->id;
        $resultado ->status='ok';
        return $resultado;
    }
    function unir_partida($codigo,$idjugador,$idpersonaje){
         $resultado =new \stdClass();
        // 1 validar que existe una partida en la base de datos en el codigo proporcionado 
        //SELECT * FROM partida WHERE codigo MHNY;
        $partida=Partida::where('codigo',$codigo)->first();
        if($partida){
             //Si existe la partida
             //1.1 validamos que el jugadir se haya inscrito en la partida
            //SELECT *FROM partidaxjugador WHERE idjugador=20 AND  idpartida =10;
            $pxj=PartidaxJugador::where('idjugador',$idjugador)->where('idpartida',$partida->id)->first();
            if(!$pxj){
                //No existe  o que el usuario o el jugador no esta enscrito en la partida
                 //2 inscribir el usuario en la partida 
                        $partidaxjugador =new PartidaxJugador();
                        // PARA INSCRIBIR AL USUARIO QUE SE CREO EN LA BASE DE DATOS
                        $partidaxjugador->idpartida =$partida->id;
                        $partidaxjugador->idjugador =$idjugador;
                        $partidaxjugador->puntos=100;
                        $partidaxjugador->turno =0;
                        $partidaxjugador->status=0;
                        $partidaxjugador->idpersonaje=$idpersonaje;
                        $partidaxjugador->save();
                        
                        $resultado->status=('ok');
                        $resultado->idpartida=$partida->id;
                        $resultado->idpersonaje=$idpersonaje;
                        $resultado->mensaje='incripcion exitosa';
            }
            else{

                //existe o que el jugador si esta inscrito en la partida
                $resultado->status=('not ok');
                $resultado->mensaje='El jugador ya esta inscrito';
                
            }
        }
        else{
            //No existe la partida
            $resultado->status=('not ok');
            $resultado->mensaje='no existe la partida con el codigo proporcionado';
        }
        return $resultado;
    }
    function iniciar_partida($idpartida){
        //1 cambiar el status de la partida a 1
        $partida= Partida::find($idpartida);
        //$partida->nombre = $idpartida->nombre;
        $partida->status=1;
        $partida->turno_actual=1;
        $partida->save();
        // 2 el turno actual de la partida en 1 
        // 3 asignar turnos 
        // 3.1 obtener los jugadores de la partida 
        $jugadores=PartidaxJugador::where('idpartida',$idpartida)->get();
        //3.2 Contar los Jugadores de la partida
        $numero_jugadores=count($jugadores);
        //3:3 crear un arreglo de turnos dependiendo del numero de jugadores 
        $turnos=range(1,$numero_jugadores);
        //3.4 revolver ese arreglo de turnos
        shuffle($turnos);
        //3.5 asignar esos turnos a los jugadores
        $indice_turnos=0;
        foreach($jugadores as $jugador){
            PartidaxJugador::where('idpartida',$idpartida)
                            ->where('idjugador',$jugador->idjugador)
                            ->update(
                                ["turno"=>$turnos[$indice_turnos]]
                            );
            $indice_turnos++;
        }
        //dd($turnos);

        /*
        SELECT * FROM partidaxjugador 
        WHERE idpartida=4
         */
    }
    function iniciar_turno($idpartida,$idjugador){
         $resultado = new \stdClass();
        //1-obtener el turno actual de la partida
        $partida=Partida::find($idpartida); 
        //2-obtener el turno el jugadior en la partida
        $partidaxjugador=PartidaxJugador::where('idjugador',$idjugador)
                        ->where('idpartida',$idpartida)
                        ->first();
        //3-comparo el turno_actual con el turno del jugador en la partida 
        if($partida->turno_actual==$partidaxjugador->turno){
            //si es turno
            $resultado->status='ok';
            $resultado->mensaje='Tu turno ha comenzado correctamente';
            $servicio_turno=new ServicioTurno();
            //$resultado=$servicio_turno->iniciar_turno($partida->id,$idjugador);
          

        }
        else{
            //No es tu turno
            $resultado->status='not ok';
            $resultado->mensaje='no es tu turno';
        }
        return $resultado;
    }
    function iniciar_turno_nivel($idpartida,$idjugador,$idnivel){
         $servicio_turno=new ServicioTurno();
         $monstruo = Monstruo::where('nivel', $idnivel)->inRandomOrder()->first();
         $partida = Partida::find($idpartida); 
         $resultado=$servicio_turno->iniciar_turno($idpartida,$idjugador,$idnivel);
         return $resultado;


    }
    function cambiar_turno($idpartida){
        //obtener la informacion de la partida 
        $partida=Partida::find($idpartida);
        $partida->turno_actual++;
        $partida->save();

        

    }
 

function detalle_partida($idpartida, $idjugador){
    $resultado = new \stdClass();

    // 1. Obtener la partida
    $partida = Partida::find($idpartida);

    if (!$partida) {
        $resultado->status = 'NOT OK';
       $resultado->mensaje = 'La partida no existe';
        return $resultado;
    }

    // 2. Obtener el registro del jugador en la partida
    $pxj = PartidaxJugador::where('idpartida', $idpartida)
                          ->where('idjugador', $idjugador)
                          ->first();

    if (!$pxj) {
       $resultado->status = 'NOT OK';
        $resultado->mensaje = 'No estás inscrito en esta partida';
        return $resultado;
    }

    // 3. Obtener el personaje del jugador
    $personaje = Personaje::find($pxj->idpersonaje);

    // 4. Obtener todos los jugadores inscritos
    $jugadores = PartidaxJugador::where('idpartida', $idpartida)
                                ->join('jugador', 'jugador.id', '=', 'partidaxjugador.idjugador')
                                ->join('personaje', 'personaje.id', '=', 'partidaxjugador.idpersonaje')
                                ->select(
                                    'jugador.nombre as nombre_jugador',
                                    'partidaxjugador.puntos',
                                    'partidaxjugador.turno',
                                    'personaje.nombre as nombre_personaje'
                                )
                                ->get();

    // 5. Llenamos el objeto detalle
   $resultado->status = 'OK';
    $resultado->partida = $partida;
   $resultado->jugador = $pxj;
   $resultado->personaje = $personaje;
   $resultado->jugadores = $jugadores;
   $resultado->turno_actual = $partida->turno_actual;
   $resultado->ganador = $partida->ganador;

    return $resultado;
}



}
