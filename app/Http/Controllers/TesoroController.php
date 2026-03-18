<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tesoro;
use Illuminate\Support\Facades\File;

class TesoroController extends Controller
{
    // Mostrar listado
    public function index() {
        $datos['lista'] = Tesoro::all();
        return view('tesoro.listado')->with($datos);
    }

    // Mostrar formulario
    public function formulario($id = 0){
        $datos = [];

        if($id == 0){
            $datos['tesoro'] = new Tesoro();
            $datos['operacion'] = 'Agregar';
        } else {
            $datos['tesoro'] = Tesoro::find($id);
            $datos['operacion'] = 'Modificar';
        }
        return view("tesoro.formulario")->with($datos);
    }

    // Guardar datos
    public function save(Request $request){
        $archivo = $request->file("foto");

        switch ($request->operacion) {

            
            case "Agregar":
                $tesoro = new Tesoro();
                $tesoro->nombre = $request->nombre;
                $tesoro->nivel = $request->nivel;
                $tesoro->foto = "";
                $tesoro->save();

                if ($archivo) {
                    $nombre_archivo = 'tesoro-' . $tesoro->id . '.' . $archivo->getClientOriginalExtension();
                    $archivo->move(public_path('tesoros'), $nombre_archivo);
                    $tesoro->foto = $nombre_archivo;
                    $tesoro->save();
                }
                break;

            
            case "Modificar":
                $tesoro = Tesoro::find($request->id);

                $tesoro->nombre = $request->nombre;
                $tesoro->nivel = $request->nivel;

                if ($archivo) {
                    if ($tesoro->foto != "") {
                        $ruta = public_path('tesoros/' . $tesoro->foto);
                        if (file_exists($ruta)) {
                            unlink($ruta);
                        }
                    }

                    $nombre_archivo = 'tesoro-' . $tesoro->id . '.' . $archivo->getClientOriginalExtension();
                    $archivo->move(public_path('tesoros'), $nombre_archivo);
                    $tesoro->foto = $nombre_archivo;
                }
                $tesoro->save();
                break;

            // ---------------------------------------
            // ELIMINAR TESORO
            // ---------------------------------------
            case "Eliminar":
                $tesoro = Tesoro::find($request->id);

                if ($tesoro->foto != "") {
                    $ruta = public_path('tesoros/' . $tesoro->foto);
                    if (file_exists($ruta)) {
                        unlink($ruta);
                    }
                }

                $tesoro->delete();
                break;
        }

        return redirect()->route("tesoro");
    }

    // Mostrar foto desde public/tesoros/
    public function mostrar_foto($foto) {
        $path = public_path("tesoros/" . $foto);
        if (!file_exists($path)) {
            abort(404);
        }
        $file = File::get($path);
        $type = File::mimeType($path);
        return response($file, 200)->header("Content-Type", $type);
    }
}
