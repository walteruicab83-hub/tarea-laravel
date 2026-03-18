<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoJugador;

class TipoJugadorController extends Controller
{
    // Mostrar listado
    public function index() {
        $datos['lista'] = TipoJugador::all();
        return view('tipo_jugador.Listado')->with($datos);
    }

    // Mostrar formulario
    public function formulario($id = 0){
    $datos = [];
    if($id == 0){
        $datos['tipo_jugador'] = new TipoJugador();
        $datos['operacion'] = 'Agregar';
    } else {
        $datos['tipo_jugador'] = TipoJugador::find($id);
        $datos['operacion'] = 'Modificar';
    }
    return view("tipo_jugador.formulario")->with($datos);
}

    // Guardar datos
    public function save(Request $request) {
        switch ($request->input('operacion')) {
            case 'Agregar':
                $tipo_jugador = new TipoJugador();
                $tipo_jugador->nombre = $request->nombre;
                $tipo_jugador->save();
                break;

            case 'Modificar':
                $tipo_jugador = TipoJugador::find($request->id);
                $tipo_jugador->nombre = $request->nombre;
                $tipo_jugador->save();
                break;

            case 'Eliminar':
                $tipo_jugador = TipoJugador::find($request->id);
                $tipo_jugador->delete();
                break;
        }

        return redirect()->route('tipo_jugador');
    }
}
