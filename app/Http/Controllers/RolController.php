<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Rol;
use Illuminate\Support\Facades\DB;
use View;



class RolController extends Controller
{
    function index()
    {
        $datos=array();
        $datos['lista']=Rol::all();
        return view('rol.listado',$datos);
    }

    function formulario($id=0)
    {
        $datos=array();
        if ($id==0){
            $datos['rol']= new Rol();
            $datos['operacion']='Agregar';
        }
        else{
            $datos['rol']=Rol::find($id);
            $datos['operacion']='Modificar';
        }


        //recupero la informacion del jugador a partir del id
        //$c=Jugador::find($id);
        return view('rol.formulario')->with($datos);
    }

    function guardar(Request $datos)
    {
        //Recoge todos los datos del formulario
        $contex=$datos->all();
        switch($datos['operacion']){
            case 'Agregar':
                $extra=new Rol();
                $extra->nombre=$datos['nombre'];
                $extra->save();
            break;
            case 'Modificar':
                $extra=Rol::find($datos['id']);
                $extra->nombre=$datos['nombre'];
                $extra->save();
            break;
            case 'Eliminar':
                $extra=Rol::find($datos['id']);
                $extra->delete();
            break;
        }

        return redirect()->route('rol');
       
    }
}