<?php

namespace App\Http\Controllers;

use App\Servicio\ServicioTurno;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Partida;
use App\Models\Jugador;
use App\Models\Personaje;
use App\Servicio\ServicioPartida;
use App\Models\Tesoro;
use App\Models\Monstruo;
use App\Models\PartidaxJugador;




class PartidaController extends Controller{
     function formulario($id = 0){
    $datos = [];
    if($id == 0){
        $datos['partida'] = new Partida();
        $datos['operacion'] = 'Agregar';
    } else {
        $datos['partida'] = Partida::find($id);
        $datos['operacion'] = 'Modificar';
    }
    $datos['personaje']=Personaje::all();
    return view("partida.formulario")->with($datos);
 }
 function save(Request $request){
    $context=$request->all();
    //1 obtener el idusuario de la sesion
    $idusuario = Auth::user()->id;
    // 2 obtener el jugador asociado al jugador
    $jugador =Jugador::where('idusuario',$idusuario)->first();
    $servicio = new ServicioPartida();
    //obtener el usuario  de la sesion
    $servicio -> crear($context['nombre'],$context['codigo'],$jugador->id,$context['idpersonaje']);
     
    return redirect()->route('jugador.profile');
 }
function formulario_unir(){
    $datos=array();
    $datos=['personaje'=>Personaje::all()];
    return view('partida.unir')->with($datos);
}
function unir_partida(Request $request){
    $context=$request->all();
    //1 obtener el idusuario de la sesion
    //$idusuario = Auth::user()->id;
    // 2 obtener el jugador asociado al jugador
    //$jugador =Jugador::where('idusuario',$idusuario)->first();
    $jugador=dame_jugador();
     $servicio = new ServicioPartida();
     $r1=$servicio->unir_partida($context['codigo'],$jugador->id, $context['idpersonaje']);
     if($r1->status=='ok'){
        return view('partida.unir_exitoso');
     }
     else{
        $datos=array();
        $datos['mensaje']=$r1->mensaje;
        return view('partida.unir_noexitoso')->with($datos);
     }
}
function iniciar(Request $request){
    $context=$request->all();
    $servicio = new ServicioPartida();
    $servicio->iniciar_partida($context['idpartida']);
    return view('partida.iniciar_exitoso');
   
}
function iniciar_turno(Request $request){
    $context=$request->all();
     //1 obtener el idusuario de la sesion
   // $idusuario = Auth::user()->id;
    // 2 obtener el jugador asociado al jugador
    //$jugador =Jugador::where('idusuario',$idusuario)->first();
    $jugador =dame_jugador();
    $servicio=new ServicioPartida();
    $r2 = $servicio->iniciar_turno($context['idpartida'], $jugador->id);
    if($r2->status=='ok'){
         $servicio_turno=new ServicioTurno();
        //le informo al usuario que su turno se inicio 
        $r4=$servicio_turno->validar_turno_activo($context['idpartida'],$jugador->id);
            //si tiene un turno activo
        if($r4->status=='OK'){
        $datos=array();
        $datos['enemigo']=$r4->nombre_enemigo;
        $datos['danio']=$r4->danio;
         $datos['idturno']=$r4->idturno;
         $monstruo = Monstruo::find($r4->idenemigo);
         $datos['monstruo'] = $monstruo;
        return view('turno.inicio')->with($datos);

    }
    else{
        $datos=array();
        $datos['idpartida']=$context['idpartida'];
        return view('turno.seleccionar_nivel')->with($datos);
        }
     }
        
     else{
        //le informo al usuario el error 
        $datos=array();
        $datos['mensaje']=$r2->mensaje;
        return view('turno.noinicio')->with($datos);
    }
   
}
function iniciar_turno_nivel(Request $request){
    $context=$request->all();
     $jugador =dame_jugador();
     $servicio = new ServicioPartida();
     $resultado=$servicio->iniciar_turno_nivel($context['idpartida'],$jugador->id,$context['idnivel']);
     $datos=array();
     $datos['enemigo']=$resultado->nombre_enemigo;
     $datos['danio']=$resultado->danio;
     $datos['idturno']=$resultado->idturno;
     
     $datos['monstruo'] = $resultado->enemigo;
     if($resultado->status=='OK'){
        return view('turno.inicio')->with($datos);

    
}

}
function atacar_mounstruo(Request $request){
    $servicio_turno=new ServicioTurno();
    $context=$request->all();
    $r6=$servicio_turno->atacar($context['idturno']);
    if($r6->status=='OK'){
        
       
        $datos=array();
        $datos['premio']=$r6->nombre_premio;
        $datos['puntos']=$r6->puntos;
        $tesoro = Tesoro::where('nombre', $r6->nombre_premio)->first();
        $datos['tesoro'] = $tesoro;
         return view('turno.gano')->with($datos);
        
    }
    else{
        $datos=array();
        $datos['idturno']=$context['idturno'];
        return view('turno.perdio')->with($datos);
    }
}
function ataque_monstruo(Request $request){
    $context=$request->all();
    $servicio_turno=new ServicioTurno();
    $r6=$servicio_turno->ataque_monstruo($context['idturno']);
    $datos=array();
   $datos = ['mensaje' => $r6->mensaje];
    return view('turno.resultado_ataque')->with($datos);
}
function detalle($idpartida){
    $datos = array();

    $jugador = dame_jugador();

    $servicio = new ServicioPartida();
    
    // Llamas al servicio que ya existe
    $detalle = $servicio->detalle_partida($idpartida, $jugador->id);
    
    // Guardas el resultado en la vista
    $datos['detalle'] = $detalle;

    return view('partida.detalle')->with($datos);
}

}
