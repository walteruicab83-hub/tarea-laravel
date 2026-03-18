<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partidas;

class PartidasController extends Controller
{
    public function index() {
        $datos['lista'] = Partidas::all();
        return view('partidas.listado')->with($datos);
    }

    public function formulario($id = 0) {
        $datos = [];
        if ($id == 0) {
            $datos['partidas'] = new Partidas();
            $datos['operacion'] = 'Agregar';
        } else {
            $datos['partidas'] = Partidas::find($id);
            $datos['operacion'] = 'Modificar';
        }
        return view('partidas.formulario')->with($datos);
    }

    public function save(Request $request) {
        switch ($request->input('operacion')) {
            case 'Agregar':
                $partida = new Partidas();
                break;
            case 'Modificar':
                $partida = Partidas::find($request->id);
                break;
            case 'Eliminar':
                $partida = Partidas::find($request->id);
                $partida->delete();
                return redirect()->route('partidas');
        }

        $partida->nombre = $request->nombre;
        $partida->fecha = $request->fecha;
        $partida->codigo = $request->codigo;
        $partida->save();

        return redirect()->route('partidas');
    }
}
