<?php
namespace App\Servicio;
use App\Models\Monstruo;
use App\Models\Partida;
use App\Models\PartidaxJugador;
use App\Models\Turno;
use App\Models\Danio;
use App\Models\Tesoro;
use App\Servicio\ServicioPartida;
use Illuminate\Cache\RateLimiting\Limit;
use App\Models\Personaje;


class ServicioTurno{

    function dame_mounstruo($nivel){
        return Monstruo::where('nivel',$nivel)
                    ->inRandomOrder()
                    ->Limit(1)
                    ->first();


    }
    function dame_tesoro($nivel){
        return Tesoro::where('nivel',$nivel)
                    ->inRandomOrder()
                    ->Limit(1)
                    ->first();


    }
    

   function iniciar_turno($idpartida,$idjugador,$idnivel){
    $resultado = new \stdClass();
    //Registra el turno en la BD
    $turno = new Turno();
    $turno->idpartida = $idpartida;
    $turno->idjugador = $idjugador;
    $turno->status = 1;

    //obtener un enemigo de forma aleatoria
    $monstruo = $this->dame_mounstruo($idnivel) ?? Monstruo::first();

    //obtener el personaje que tiene el jugador en la partida
    $pxj = PartidaxJugador::where('idpartida',$idpartida)
                          ->where('idjugador',$idjugador)
                          ->first();

    //obtener el daño necesario para que el personaje le gane al monstruo
    $danio = Danio::where('idmonstruo',$monstruo->id)
                  ->where('idpersonaje',$pxj->idpersonaje)
                  ->first();

    $turno->idenemigo = $monstruo->id;
    $turno->idpremio = 0;
    $turno->gano = 0;
    $turno->puntos = 0;
    $turno->save();

    
    $resultado->enemigo = $monstruo;              
    $resultado->nombre_enemigo = $monstruo->nombre; 

    $resultado->status = 'OK';
    $resultado->mensaje = 'Turno Creado Exitosamente';
    $resultado->idturno = $turno->id;
    $resultado->danio = $danio->valor;

    return $resultado;
}


    function validar_turno_activo($idpartida,$idjugador){
           $resultado =new \stdClass();
        /* 
        SELECT * FROM turno
        Where status=1
        AND idpartida=4
        AND idjugador=15
        */
        $turno=Turno::where('status',1)
                ->where('idpartida',$idpartida)
                ->where('idjugador',$idjugador)
                ->first();
        if($turno){
                //el jugador tiene un turno activo en la partida
                $resultado->status='OK';
                $resultado->idenemigo=$turno->idenemigo;
                 $resultado->idturno=$turno->id;
                $monst=Monstruo::find($turno->idenemigo);
                $resultado->nombre_enemigo=$monst?->nombre;
                //obtener el personaje de la partida
                $pxj=PartidaxJugador::where('idpartida',$idpartida)
                        ->where('idjugador',$idjugador)
                        ->first();
                //obtenemos el danio de monstruo
                $danio=Danio::where('idmonstruo',$monst?->id??0)
                ->where('idpersonaje',$pxj->idpersonaje??0)
                ->first();
                $resultado->danio=$danio?->valor;
                
        }
        else{
                //el jugador no tiene u turno activo en la partida 
                $resultado->status='Not OK';
                $resultado->mensaje='No tiene un turno activo entoces escoge un nivel';
        }
        return $resultado;
    }
    function atacar($idturno){
        $resultado =new \stdClass();
        //1 obtener la informacion del turno
        $turno=Turno::find($idturno);

        //2 obtener los dados
        //para que pierda o gane le mueve los dados 
        //el dado a¿de aca abajo es aleoatorio 
        //$dados=tirar_dado();
        $dados=12;
       
       
        //3 obtener el perosnaje del jugador de partida 
         $pxj=PartidaxJugador::where('idpartida',$turno->idpartida)
                        ->where('idjugador',$turno->idjugador)
                        ->first();
        //4 obtener  el valor  del danio para el enmigo y  el peerosnaje
        $danio = Danio::where('idmonstruo',$turno->idenemigo)
                ->where('idpersonaje',$pxj->idpersonaje)
                ->first();
        
        
        //dd($danio->valor);
        if($danio && $dados >= $danio->valor){
                //dd('lo mataste !!');
                //5 obtener un premio de forma aleotoria
                //segun el nivel del enemigo  obtenemos la informacion del enemigo 
                $monstruo=Monstruo::find($turno->idenemigo);
                //regla 4 
                if($dados == 12){
                $tesoro = $this->dame_tesoro(6); 
                 } 
                 else {
                 $tesoro = $this->dame_tesoro($monstruo->nivel);
                }

                // 6 actualizo el turno de los siguientes campos 
                $turno->gano=1;
                $turno->idpremio=$tesoro->id;
                $turno->puntos=$tesoro->valor??0;
                $turno->status=0;
                $turno->save();
                $resultado->status ='OK';
                $resultado->nombre_premio=$tesoro->nombre;
                $resultado->puntos=$tesoro->valor;
                //mostrar la foto del tesoro 

                //aumentar los turno del jugador en esa partida
                /*
                UPDATE partidaxjugador
                SENT puntos=100
                WHERE idjugador=14 AND idpartida23
                 */
                PartidaxJugador::where('idjugador',$turno->idjugador)
                        ->where('idpartida',$turno->idpartida)
                        ->update(
                                [
                                       
                                        'puntos'=> $pxj->puntos + $tesoro->valor 
                                        
                                ]
                                );
                
                                
                
        //Comparar los puntos de la tabla partidaxjugador
       $personaje = Personaje::find($pxj->idpersonaje);
        $pxj_actualizado = PartidaxJugador::where('idjugador', $turno->idjugador)
                        ->where('idpartida', $turno->idpartida)
                        ->first();

        $personaje =Personaje::find($pxj_actualizado->idpersonaje);

        if($pxj_actualizado->puntos >= $personaje->objetivo){

            // La partida ha sido ganada
            $partida = Partida::find($turno->idpartida);

            $partida->status = 2; // TERMINADA
            $partida->ganador = $turno->idjugador;
            $partida->save();

            // Marcamos en el resultado que la partida ya terminó
            $resultado->partida_terminada = true;
            $resultado->ganador = $turno->idjugador;

            return $resultado;
        }
        //FIN DE LA NUEVA REGLA


                //con el objtivo del personaje 

                //cambiar el turno de la partida

                $servicio=new ServicioPartida();
                $servicio->cambiar_turno($turno->idpartida);


        }
        else{
                
                $resultado->status='Not Ok'; 
        }
        return $resultado;

    }
    function ataque_monstruo($idturno){
         $resultado =new \stdClass();
         $resultado->mensaje = '';
        $dados=tirar_dado();
        //para que pierda tus puntos y tu premio le mueves a los dados valor mas chico
       $dados=12;
        switch($dados){
                //me salve
                case 7;
                //obtener la informacion del turno
                $turno=Turno::find($idturno);
                $turno->status=0;
                $turno->save();
                $servicio=new ServicioPartida();
                $servicio->cambiar_turno($turno->idpartida);
                $resultado->mensaje='Te salvaste el enemigo fallo';
                break;
                //matar al jugador
                case 2;
                //obtener los datos del turno
                $turno=Turno::find($idturno);
                //1 elminar los puntos de la partida
              PartidaxJugador::where('idjugador', $turno->idjugador)
                        ->where('idpartida', $turno->idpartida)
                                 ->update([
                                 'puntos' => 0,
                                'status' => 3,
                                 ]);

                //2 eliminar los premios
                /*
                UPDATE turno SET idpremio=0 WHERE idjugador=1 AND idpartida=14
                 */
                Turno::where('idjugador',$turno->idjugador)
                        ->where('idpartida',$turno->idpartida)
                        ->update(
                                [
                                        'idpremio'=>0
                                ]
                                );
                //3 terminar el turno 
                $turno->status=2;
                $turno->save();
                 $servicio=new ServicioPartida();
                $servicio->cambiar_turno($turno->idpartida);
                 $resultado->mensaje='te han mantado ya no puedes jugar y te quedaste sin puntos';

                break;
        }
        return $resultado;
    }


}