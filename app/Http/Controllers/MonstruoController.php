<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Monstruo;
use Illuminate\Support\Facades\File;

class MonstruoController extends Controller
{
    // Mostrar listado
    public function index() {
        $datos['lista'] = Monstruo::all();
        return view('monstruo.listado')->with($datos);
    }

    // Mostrar formulario
    public function formulario($id = 0){
        $datos = [];
        $datos['tipos'] = Monstruo::all(); // si quieres listar tipos de monstruos

        if($id == 0){
            $datos['monstruo'] = new Monstruo();
            $datos['operacion'] = 'Agregar';
        } else {
            $datos['monstruo'] = Monstruo::find($id);
            $datos['operacion'] = 'Modificar';
        }
        return view("monstruo.formulario")->with($datos);
    }

    // Guardar datos
    public function save(Request $request){
        $archivo = $request->file("foto");

        switch ($request->input("operacion")) {
            case "Agregar":
                $monstruo = new Monstruo();
                $monstruo->nombre = $request->nombre;
                $monstruo->nivel = $request->nivel;
                $monstruo->foto ='';
                $monstruo->save();

                if ($archivo) {
                    $nombre_archivo = 'foto-' . $monstruo->id . '.' . $archivo->getClientOriginalExtension();
                    $archivo->move(public_path('fotos'), $nombre_archivo);
                    $monstruo->foto = $nombre_archivo;
                    $monstruo->save();
                }
                break;

            case "Modificar":
                $monstruo = Monstruo::find($request->id); 
                $monstruo->nombre = $request->nombre;
                $monstruo->nivel = $request->nivel;

                if ($archivo) {
                    if ($monstruo->foto != "") {
                        $ruta = public_path('fotos/' . $monstruo->foto);
                        if (file_exists($ruta)) {
                            unlink($ruta);
                        }
                    }
                    $nombre_archivo = 'foto-' . $monstruo->id . '.' . $archivo->getClientOriginalExtension();
                    $archivo->move(public_path('fotos'), $nombre_archivo);
                    $monstruo->foto = $nombre_archivo;
                }
                $monstruo->save();
                break;

            case "Eliminar":
                $monstruo = Monstruo::find($request->id); 
                if ($monstruo->foto != "") {
                    $ruta = public_path('fotos/' . $monstruo->foto);
                    if (file_exists($ruta)) {
                        unlink($ruta);
                    }
                }
                $monstruo->delete();
                break;
        }

        return redirect()->route("monstruo");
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
