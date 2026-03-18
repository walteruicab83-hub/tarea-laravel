<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Edad;
use App\Models\Ocupacion;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Extra;
use Faker\Factory as Faker;
use App\Servicio\ServicioKPI;
use stdClass;


class DashBoardController extends Controller{
 
function index(){
    $datos=array();
    $datos['productos'] = Producto::all();
    $datos['generos'] = array('Hombre','Mujer','No indica');
    $datos['canales'] = array('APP','WEB','TAQUILLA','Kiosko');
    $datos['edades'] = Edad::all();
    $datos['ocupaciones'] = Ocupacion::all();
    return view('dashboard.index')->with($datos);
}

function total_ventas(Request $request){
    $context=$request->all();
        //dd($context);
        $servicio=new ServicioKPI();
        $objeto=new StdClass();
        if(isset($context['idproducto']))
            $objeto->idproducto=$context['idproducto'];
        if(isset($context['canal']))
            $objeto->canal=$context['canal'];
        $info=$servicio->total_ventas($objeto);
        //dd($info[0]->total);

        $objeto1=new StdClass();
        $objeto1->tendencias=true;
        if(isset($context['idproducto']))
            $objeto1->idproducto=$context['idproducto'];
        if(isset($context['canal']))
            $objeto1->canal=$context['canal'];
        //$objeto1->meses=6;
        $info2=$servicio->total_ventas($objeto1);
        //dd($info2);

        $resultado=new stdClass();
        $resultado->tendencias=$info2;
        $resultado->total=$info[0]->total;

        return response()->json($resultado);
}

function total_ventas_canal(){
    $servicio= new ServicioKPI();
    $objeto=new stdClass();
    $info=$servicio->tendencias_canal($objeto);
    $objeto1=new stdClass();
    $objeto1->tendencias=true;
     //$objeto1->meses=6;
    $info2=$servicio->tendencias_canal(($objeto1));
    


    $resultado= new stdClass();
    $resultado->tendencias=$info2;
    $resultado->canales=$info;

    return response()->json($resultado);
}

function total_ventas_productos(){
    $servicio= new ServicioKPI();
    $objeto= new stdClass();
    $info=$servicio->ventas_productos($objeto);

    $resultado=new stdClass();
    $resultado->top=$info[0];
    $resultado->bottom=$info[count($info)-1];
    $resultado->productos=$info;


      $objeto1= new stdClass();
      $objeto1->tendencias=true;
      //para poder ver un producto en especifico
      //$objeto1->tendencias=3;
      $info2=$servicio->ventas_productos($objeto1);
      //dd($info2);
      $resultado->tendencias=$info2;

    

    return response()->json($resultado);
}
function total_ventas_categoria(Request $request){
    $context=$request->all();
    //dd($context);
    $servicio= new ServicioKPI();
    $objeto=new stdClass();
     if(isset($context['genero']))
        $objeto->genero=$context['genero'];
    $resultado=new stdClass();
     $info=$servicio->total_categorias($objeto);
     $resultado->categorias=$info;
     return response()->json($resultado);
}
function demografico_genero(Request $request){
    $context=$request->all();
    $servicio= new ServicioKPI();
    $objeto=new stdClass();
    if(isset($context['idedad']))
        $objeto->idedad=$context['idedad'];
    
    if(isset($context['idocupacion']))
        $objeto->idocupacion=$context['idocupacion'];
    $resultado=new stdClass();
    $resultado=$servicio->demografico_genero($objeto);
    return response()->json($resultado);

}
//demografico de edad por genero
function demografico_genero_edad(Request $request){
    
        $context=$request->all();
        $servicio=new ServicioKPI();
        $objeto=new StdClass();
        if(isset($context['idocupacion']))
            $objeto->idocupacion=$context['idocupacion'];
        if(isset($context['idgenero']))
            $objeto->idgenero=$context['idgenero'];
        $resultado=new StdClass();
        $resultado=$servicio->demografico_edad($objeto);
        return response ()->json($resultado);

}
function analisis_productos_genero(Request $request){
       $context=$request->all();
        $servicio=new ServicioKPI();
        $objeto=new StdClass();
        if(isset($context['genero']))
            $objeto->genero=$context['genero'];
        $info=$servicio->analisis_productos_genero($objeto);
        $resultado=new StdClass();
        $resultado->productos=$info;

        return response()->json($resultado);

}

}
