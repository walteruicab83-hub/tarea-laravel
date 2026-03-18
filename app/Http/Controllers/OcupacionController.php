<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Ocupacion;
use Illuminate\Support\Facades\DB;
use View;



class OcupacionController extends Controller
{
    function index()
    {
        $datos=array();
        $datos['lista']=Ocupacion::all();
        return view('ocupacion.listado',$datos);
    }

    function formulario($id=0)
    {
        $datos=array();
        if ($id==0){
            $datos['ocupacion']= new Ocupacion();
            $datos['operacion']='Agregar';
        }
        else{
            $datos['ocupacion']=Ocupacion::find($id);
            $datos['operacion']='Modificar';
        }


        //recupero la informacion del jugador a partir del id
        //$c=Jugador::find($id);
        return view('ocupacion.formulario')->with($datos);
    }

    function guardar(Request $datos)
    {
        //Recoge todos los datos del formulario
        $contex=$datos->all();
        switch($datos['operacion']){
            case 'Agregar':
                $extra=new Ocupacion();
                $extra->nombre=$datos['nombre'];
                $extra->save();
            break;
            case 'Modificar':
                $extra=Ocupacion::find($datos['id']);
                $extra->nombre=$datos['nombre'];
                $extra->save();
            break;
            case 'Eliminar':
                $extra=Ocupacion::find($datos['id']);
                $extra->delete();
            break;
        }

        return redirect()->route('ocupacion');
       
    }
}