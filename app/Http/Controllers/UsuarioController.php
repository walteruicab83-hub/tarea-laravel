<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Usuario;  
use Illuminate\Support\Facades\DB;  
use App\Models\Rol;
use View;


class UsuarioController extends Controller{
      public function index(){
        $datos = array();
        $datos = ['lista'=> Usuario :: all()] ;
        return view("usuario.Listado") -> with( $datos );
    }
    public function formulario ($id = 0){
        $datos = [];
        if($id == 0){
           $datos ['usuario'] = new Usuario();
           $datos ['operacion'] = 'Agregar';
        }
        else{
          $datos ['usuario'] = Usuario::find($id);
          $datos['operacion'] = 'Modificar';
        }
        $datos['roles'] = Rol::all();
        return view ("usuario.formulario")->with( $datos );
    }
    public function save (Request $request){
       

        switch ($request->input("operacion")) {
            case "Agregar":
                $usuario = new Usuario();
                $usuario->email = $request->email;
                if ($request->password !=''){
                $usuario->password = bcrypt ($request->password);
                }
                else{
                    $usuario ->password ='';
                } 
                $usuario->idrol = $request->idrol;
                $usuario->save();
                break;


            case "Modificar":
                $usuario = Usuario :: find( $request -> id ); 
                $usuario->email = $request -> email;
                if ($request->password != "")
                   $usuario->password = bcrypt ($request->password);
                $usuario->idrol = $request->idrol;
                $usuario-> save();
                break;

            case "Eliminar":
               $usuario = Usuario:: find( $request -> id ); 
                $usuario-> delete();
                break;
        
        }
        return redirect() -> route("usuario");   
    }
    

}