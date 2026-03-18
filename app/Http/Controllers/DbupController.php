<?php

namespace App\Http\Controllers;
use App\Models\Cliente;
use App\Models\Edad;
use App\Models\Ocupacion;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Extra;
use App\Servicio\ServicioOrden;
use Faker\Factory as Faker;
use stdClass;


class DbupController extends Controller{

var $generos=array('hombre','mujer','no indica');
var $canales=array('APP','WEB','TAQUILLA','Kiosko');

    //clientes
    function clientes(){
        $faker =Faker::create();
        $edades=Edad::all();
        $ocupaciones=Ocupacion::all();
        for($i=1;$i<=100;$i++){
        //usuarios para crear
        $usuario=new Usuario();
        $usuario->idrol=2;
        $usuario->password= bcrypt('123456');
        $usuario->email=$faker->email;
        $usuario->save();
        //para crear usuarios

        //para crear clientes fiticios 
         $apellido=$faker->lastName;
         $nombre=$faker->name;
        $cliente=new Cliente();
        $cliente->idusuario=$usuario->id;
        $cliente->nombre=$nombre. '' .$apellido;
        $cliente->idedad=$edades->random()->id;
        $cliente->idocupacion=$ocupaciones->random()->id;
        $cliente->genero=$faker->randomElement($this->generos);
        $cliente->fecha=$faker->dateTimeBetween('-2 years', 'now');

        $cliente->save();
        //para crear clientes 

       


        }
       

    }
    //clientes

    function orden(){
        $faker =Faker::create();
        $servicio= new ServicioOrden();
        $clientes=Cliente::all();
        $productos=Producto::all();
        $extras = Extra::all();

        for($i=1; $i<=100;$i++){
             $objeto= new stdClass();
        $objeto->idusuario=0;
        $objeto->idcliente=$clientes->random()->id;
        $objeto->canal=$faker->randomElement($this->canales);
        $objeto->idcanal=0;
        $objeto->fecha=$faker->dateTimeBetween('-1 year', 'now');

        $num_productos=$faker->numberBetween(1,count($productos));
        $lista_producto=$productos->random($num_productos);
        $objeto->productos=array();
        
        foreach($lista_producto as $p){

        //crear extras aleatoriamente 
        $cantidad_extras = $faker->numberBetween(1,5);
        $extras_random = $extras->random($cantidad_extras);

        // es un arreglo 
        $lista_extras =[];
        //inserta en la extra orden 
        foreach($extras_random as $extra){
            $lista_extras[]=[
                "id" => $extra->id,
                "precio" => $extra->precio,
                "cantidad" => $faker->numberBetween(1, 10 )
         ];
            
        }
        //crear extras aleatoriamente 

            $objeto->productos[]=(["id"=>$p->id
                                       ,"cantidad"=>1
                                       ,"precio"=>$p->precio
                                       ,"extras"=>$lista_extras]);
        }

        $servicio->registrar($objeto);

        }
       

    }

}


