<?php

namespace App\Http\Controllers;

use App\Models\CategoriaExtras;
use Illuminate\Http\Request;
use stdClass;
use Illuminate\Support\Facades\File;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Tamanio;
use App\Models\Extra;
use App\Models\CategoriasExtra;
use App\Servicio\ServicioOrden;



class CoffeeshopController extends Controller{




public function venta() {
      $datos=array();
      //$c1=new StdClass();
      //$c1->id=1;
      //$c1->nombre='esperreso drinks';

      //$c2=new StdClass();
      //$c2->id=2;
      //$c2->nombre='brewend drinks';

       //$c3=new StdClass();
       //$c3->id=3;
      // $c3->nombre='teas ';
       
       //$datos['categorias']=array();
        //$datos['categorias'][]=$c1;
         //$datos['categorias'][]=$c2;
          //$datos['categorias'][]=$c3;
          $datos['categorias']=Categoria::all();
          $datos['extra']=Extra::all();
          $datos['categoria_extras']=CategoriasExtra::all();
            

        return view('coffeeshop.venta')->with($datos); 
    }
    function productos(){
        $productos=array();
        //$p1 =new StdClass();
        //$p1->id=1;
       // $p1 ->nombre='latte';
        //$p1->precio=80;
        //$p1 ->descripcion ='espreso caliente ';
        //$p1->categoria=1;
        //$p1->tamanio=1;
        //$p1->foto='';

        //$p2 =new StdClass();
       // $p2->id=2;
       // $p2 ->nombre='capucino';
        //$p2->precio=70;
       // $p2 ->descripcion ='espreso caliente ';
       // $p2->categoria=2;
       // $p2->tamanio=1;
       //$p2->foto='';

        
        
        
        //$productos[]=$p1;
         //$productos[]=$p2;

         $productos=Producto::all();

         //le digo a laravel que me devuelva en formato json

         return response()->json($productos);
         
    }
    function categorias(){
      $categorias=array();
      $c1=new StdClass();
      $c1->id=1;
      $c1->nombre='esperreso drinks';

      $c2=new StdClass();
      $c2->id=2;
      $c2->nombre='brewend drinks';

       $c3=new StdClass();
       $c3->id=3;
       $c3->nombre='teassss';

       $categorias[]=$c1;
       $categorias[]=$c2;

        return response()->json($categorias);

       
      
        
    }
     function tamanios(){
      $tamanios=array();
     // $c1=new StdClass();
      //$c1->id=1;
     // $c1->nombre='Mediano';

      //$c2=new StdClass();
     // $c2->id=2;
     // $c2->nombre='Large';

      // $c3=new StdClass();
      // $c3->id=3;
      // $c3->nombre='Venti';

       //$tamanios[]=$c1;
       //$tamanios[]=$c2;
       //$tamanios[]=$c3;

       $tamanios=Tamanio::all();


        return response()->json($tamanios);

       
      
        
    }
    function guardar_orden(Request $request){
       $context=$request->all();
        $s=new ServicioOrden();
        $x=new stdClass();
        $x->idcliente=1;
        $x->idusuario=1;
        $x->productos=$context;
        $s->registrar($x);
        return response()->json($context);
    }

}
