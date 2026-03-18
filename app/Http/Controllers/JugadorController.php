<?php

namespace App\Http\Controllers;
use App\Models\Edad;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Jugador;  
use App\Models\TipoJugador; 
use App\Models\Usuario;   
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; 
use Illuminate\Support\Facades\File; 
use Illuminate\Support\Facades\Response; 

use View;

class JugadorController extends Controller
{
    public function index(){
        $datos = ['lista' => Jugador::join('tipo_jugador','jugador.tipo','=','tipo_jugador.id')
            ->join('edad','jugador.edad','=','edad.id')
            ->select(
                'jugador.id',
                'jugador.foto',
                'jugador.nombre',
                'edad.nombre as edad',
                'jugador.puntos',
                'jugador.tipo',
                'tipo_jugador.nombre as tipo_nombre'
            )
            ->get()
        ];  
        return view("jugador.Listado")->with($datos);
    }

    public function formulario($id = 0){
        $datos = [];
        $datos['tipos'] = TipoJugador::all();
        $datos['edades'] = Edad::all();
        if($id == 0){
            $datos['jugador'] = new Jugador();
            $datos['operacion'] = 'Agregar';
        } else {
            $datos['jugador'] = Jugador::find($id);
            $datos['operacion'] = 'Modificar';
        }
        return view("jugador.formulario")->with($datos);
    }

    public function save(Request $request){
        $archivo = $request->file("foto");

        switch ($request->input("operacion")) {
            case "Agregar":
                $jugador = new Jugador();
                $jugador->nombre = $request->nombre;
                $jugador->edad = $request->edad;
                $jugador->puntos = $request->puntos;
                $jugador->tipo = $request->tipo;
                $jugador->foto = '';
                $jugador->save();

                if ($archivo) {
                    $nombre_archivo = 'foto-' . $jugador->id . '.' . $archivo->getClientOriginalExtension();
                    $archivo->move(public_path('fotos'), $nombre_archivo);
                    $jugador->foto = $nombre_archivo;
                    $jugador->save();
                }
                break;

            case "Modificar":
                $jugador = Jugador::find($request->id); 
                $jugador->nombre = $request["nombre"];
                $jugador->edad = $request["edad"];
                $jugador->puntos = $request["puntos"];
                $jugador->tipo = $request["tipo"];

                if ($archivo) {
                    if ($jugador->foto != "") {
                        $ruta = public_path('fotos/' . $jugador->foto);
                        if (file_exists($ruta)) {
                            unlink($ruta);
                        }
                    }
                    $nombre_archivo = 'foto-' . $jugador->id . '.' . $archivo->getClientOriginalExtension();
                    $archivo->move(public_path('fotos'), $nombre_archivo);
                    $jugador->foto = $nombre_archivo;
                }
                $jugador->save();
                break;

            case "Eliminar":
                $jugador = Jugador::find($request->id); 
                if ($jugador->foto != "") {
                    $ruta = public_path('fotos/' . $jugador->foto);
                    if (file_exists($ruta)) {
                        unlink($ruta);
                    }
                }
                $jugador->delete();
                break;
        }

        return redirect()->route("jugador");
    }

    public function mostrar_foto($foto) {
        $path = public_path("fotos/" . $foto);
        if (!file_exists($path)) {
            abort(404);
        }
        $file = File::get($path);
        $type = File::mimeType($path);
        return response($file, 200)->header("Content-Type", $type);
    }

    function bienvenido (){
        dd('uff bienvenido jugador');
    }

    function autoregistro_form(){
        $datos = [];
        $datos['tipos'] = TipoJugador::all();
        $datos['edades'] = Edad::all();
        return view('jugador.autoregistro')->with($datos);
    }

    function autoregistro(Request $request){
        //1 registrar un usuario
        $usuario = new Usuario();
        $usuario->email = $request->email;
        $usuario->password = $request->password != '' ? bcrypt($request->password) : '';
        $usuario->idrol = 1;
        $usuario->save();

        //2 registrar el jugador
        $jugador = new Jugador();
        $jugador->nombre = $request->nombre;
        $jugador->edad = $request->edad;
        $jugador->puntos = 0;
        $jugador->tipo = $request->tipo;
        $jugador->foto = '';
        $jugador->idusuario = $usuario->id;
        $jugador->save();

        $archivo = $request->file("foto");
        if ($archivo) {
            $nombre_archivo = 'foto-' . $jugador->id . '.' . $archivo->getClientOriginalExtension();
            $archivo->move(public_path('fotos'), $nombre_archivo);
            $jugador->foto = $nombre_archivo;
            $jugador->save();
        }

        //3 iniciar sesión
        Auth::loginUsingId($usuario->id);
        return redirect()->route('jugador.profile');
    }

    function profile(){
        $idusuario = Auth::user()->id;
        $jugador = Jugador::where('idusuario',$idusuario)->first();
        /*
        SELECT partida.nombre
                ,partida.status
                ,partida.turno_actual
                ,partidaxjugador.puntos
                ,personaje.nombre as personaje
        FROM partida
        JOIN partidaxjugador ON partida->id=partidaxjugador.idpartida
        JOIN personaje ON partidaxjugador.idpersonaje=personaje.id
        WHERE partidaxjugador.idjugador=14;
         */
       $partida = DB::table('partida')
                    ->join('partidaxjugador', 'partida.id', '=', 'partidaxjugador.idpartida')
                    ->join('personaje', 'personaje.id', '=', 'partidaxjugador.idpersonaje')
                    ->leftJoin('partidaxjugador as turno', function($join){
                    $join->on('turno.idpartida', '=', 'partida.id')
                     ->on('turno.turno', '=', 'partida.turno_actual');
                    })
                    ->leftJoin('jugador as jugadorTurno', 'jugadorTurno.id', '=', 'turno.idjugador')
            ->select(
            'partida.id as idpartida',
                    'partida.nombre',
                    'partida.status',
                    'partida.turno_actual',
                     'partidaxjugador.puntos',
                    'personaje.nombre as personaje',
                    'jugadorTurno.nombre as jugador_turno',
                    'jugadorTurno.foto as jugador_foto'
                )
                ->where('partidaxjugador.idjugador', $jugador->id)
                 ->get();
        $datos['partidas'] = $partida;
        return view('jugador.profile')->with($datos);
    }

}
