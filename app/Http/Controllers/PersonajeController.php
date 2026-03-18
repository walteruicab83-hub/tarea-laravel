<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personaje;
use Illuminate\Support\Facades\File;

class PersonajeController extends Controller
{
    // Mostrar listado
    public function index() {
        $datos['lista'] = Personaje::all();
        return view('personaje.listado')->with($datos);
    }

    // Mostrar formulario
    public function formulario($id = 0){
        $datos = [];

        if($id == 0){
            $datos['personaje'] = new Personaje();
            $datos['operacion'] = 'Agregar';
        } else {
            $datos['personaje'] = Personaje::find($id);
            $datos['operacion'] = 'Modificar';
        }
        return view("personaje.formulario")->with($datos);
    }

    // Guardar datos
    public function save(Request $request){
        $archivo = $request->file("foto");

        switch ($request->input("operacion")) {
            case "Agregar":
                $personaje = new Personaje();
                $personaje->nombre = $request->nombre;
                $personaje->foto = '';
                $personaje->save();

                if ($archivo) {
                    $nombre_archivo = 'foto-' . $personaje->id . '.' . $archivo->getClientOriginalExtension();
                    $archivo->move(public_path('personajes'), $nombre_archivo);
                    $personaje->foto = $nombre_archivo;
                    $personaje->save();
                }
                break;

            case "Modificar":
                $personaje = Personaje::find($request->id); 
                $personaje->nombre = $request->nombre;

                if ($archivo) {
                    if ($personaje->foto != "") {
                        $ruta = public_path('personajes/' . $personaje->foto);
                        if (file_exists($ruta)) {
                            unlink($ruta);
                        }
                    }
                    $nombre_archivo = 'foto-' . $personaje->id . '.' . $archivo->getClientOriginalExtension();
                    $archivo->move(public_path('personajes'), $nombre_archivo);
                    $personaje->foto = $nombre_archivo;
                }
                $personaje->save();
                break;

            case "Eliminar":
                $personaje = Personaje::find($request->id); 
                if ($personaje->foto != "") {
                    $ruta = public_path('personajes/' . $personaje->foto);
                    if (file_exists($ruta)) {
                        unlink($ruta);
                    }
                }
                $personaje->delete();
                break;
        }

        return redirect()->route("personaje");
    }

    // Mostrar foto desde la carpeta public/personajes
    public function mostrar_foto($foto) {
        $path = public_path("personajes/" . $foto);
        if (!file_exists($path)) {
            abort(404);
        }
        $file = File::get($path);
        $type = File::mimeType($path);
        return response($file, 200)->header("Content-Type", $type);
    }
}
