<?php
namespace App\Servicio;

use stdClass;
use App\Models\Orden;
use App\Models\DetalleOrden;
use App\Models\ExtraOrden;

class ServicioOrden{

/**
 * $productos Lista de los productos de la orden 
 * $idcliente es queine sta comprando 
 * $idusuario es el quein esta realizado la venta 
 * $canal(opcional) representa el canal de venta 
 * $idcanal (opcionalrepresenta el identificador del canal 
 * $fecha(opcional) representar la fecha de la venta
 * $status (opcional) 
 */
//function registrar($productos.$idcliente,$canal,$idcanal)
function registrar($objeto){
    //para guardar la orden 
    $o=new Orden();
    $o->idusuario=$objeto->idusuario;
    $o->idcliente=$objeto->idcliente;
    $o->total=0;

    if(isset($objeto->canal))
      $o->canal=$objeto->canal;
    else
        $o->canal='WEB';
    if(isset($objeto->idcanal))

     $o->idcanal=$objeto->idcanal;

     else
        $o->idcanal=0;


    if(isset($objeto->fecha))
    $o->fecha=$objeto->fecha;
    else 
        $o->fecha=now();

     if(isset($objeto->status))
    $o->status=$objeto->status;
    else 
        $o->status=1;



    $o->num_productos=0;
    $o->save();

    $total=0;
    $num_productos=0;
    
    //para inserta en el detalle orden en la base de datos 
    foreach($objeto->productos as $elemento){
         $d= new DetalleOrden();
        $d->idorden=$o->id;
        $d->idproducto=$elemento ['id'];
        if(isset($elemento['cantidad']))
            $d->cantidad=$elemento['cantidad'];
        else 
            $d->cantidad=1;
           $d->precio=$elemento['precio'];

          if(isset($elemento['idpromocion']))
            $d->idpromocion=$elemento['idpromocion'];
        else 
            $d->idpromocion=0;

        $total=$total+($d->cantidad*$d->precio);
        $num_productos=$num_productos+$d->cantidad;
        $d->save();
        
        //para que se guarde los extras en la base de datos

        foreach($elemento['extras'] as $extra){
            $ex= new ExtraOrden();
            $ex->idextra=$extra['id'];
            $ex->iddetalle_orden=$d->id;
            $ex->precio=$extra['precio'];
            if(isset($extra['cantidad']))
                $ex->cantidad=$extra['cantidad'];
            else
                $ex->cantidad=1;

            $total=$total+($ex->cantidad*$extra['precio']);
            $ex->save();

        }
       //para que se guarde los extras en la base de datos 
       


    }
    $o->total=$total;
    $o->num_productos= $num_productos;
    $o->save(); 

       
 }


}