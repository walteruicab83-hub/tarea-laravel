<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Danio;
use Illuminate\Support\Facades\File;

class DanioController extends Controller
{
    // Mostrar listado
    public function index() {
        $datos['lista'] = Danio::all();
        return view('danio.listado')->with($datos);
    }

    // Mostrar formulario
    public function formulario($id = 0){
        $datos = [];
        $datos['tipos'] = Danio::all(); // si quieres listar tipos de monstruos

        if($id == 0){
            $datos['danio'] = new Danio();
            $datos['operacion'] = 'Agregar';
        } else {
            $datos['danio'] = Danio::find($id);
            $datos['operacion'] = 'Modificar';
        }
        return view("danio.formulario")->with($datos);
    }

    // Guardar datos
    public function save(Request $request){
        $archivo = $request->file("foto");

        switch ($request->input("operacion")) {
            case "Agregar":
                $danio = new Danio();
                $danio->nombre = $request->nombre;
                $danio->nivel = $request->nivel;
                $danio->foto ='';
                $danio->save();

                if ($archivo) {
                    $nombre_archivo = 'foto-' . $danio->id . '.' . $archivo->getClientOriginalExtension();
                    $archivo->move(public_path('fotos'), $nombre_archivo);
                    $danio->foto = $nombre_archivo;
                    $danio->save();
                }
                break;

            case "Modificar":
                $danio = Danio::find($request->id); 
                $danio->nombre = $request->nombre;
                $danio->nivel = $request->nivel;

                if ($archivo) {
                    if ($danio->foto != "") {
                        $ruta = public_path('fotos/' . $danio->foto);
                        if (file_exists($ruta)) {
                            unlink($ruta);
                        }
                    }
                    $nombre_archivo = 'foto-' . $danio->id . '.' . $archivo->getClientOriginalExtension();
                    $archivo->move(public_path('fotos'), $nombre_archivo);
                    $danio->foto = $nombre_archivo;
                }
                $danio->save();
                break;

            case "Eliminar":
                $danio = Danio::find($request->id); 
                if ($danio->foto != "") {
                    $ruta = public_path('fotos/' . $danio->foto);
                    if (file_exists($ruta)) {
                        unlink($ruta);
                    }
                }
                $danio->delete();
                break;
        }

        return redirect()->route("danio");
    }

    // Mostrar foto desde la carpeta public/fotos
    public function mostrar_foto($foto) {
        $path = public_path("fotos/" . $foto);
        if (!file_exists($path)) {
            abort(404);
        }
        $file = File::get($path);
        $type = File::mimeType($path);
        return response($file, 200)->header("Content-Type", $type);
    }
}
