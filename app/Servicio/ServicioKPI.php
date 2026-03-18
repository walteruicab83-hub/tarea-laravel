<?php
namespace App\Servicio;

use PHPUnit\Framework\Attributes\Group;
use stdClass;
use App\Models\Orden;
use App\Models\DetalleOrden;
use App\Models\ExtraOrden;
use Illuminate\Support\Facades\DB;

class ServicioKPI{
    
      //key 
      //Perfomace
      //Indicator 

      //total de ventas de los ultimos 3 meses 
      //atributos 
      // meses -cuantos meses antes genero el KPI 
      /*

      select SUM(orden.total)
      from orden 
      where DATE_SUB(now(), INTERVAL 3 MONTH)

      // para tendencias 

      select SUM(orden.total)
             ,DATE_FORMAT(orden.fecha, '%m-%Y') as fecha
      from orden 
      where DATE_SUB(now(), INTERVAL 3 MONTH)
      gruop by DATE_FORMAT(orden.fecha, '%m-%Y')
      order by DATE_FORMAT(orden.fecha, '%m-%Y') desc

    sin filtro
    SELECT SUM(orden.total)
          ,DATE_FORMAT(orden.fecha, '%m-%Y') as fecha
    from orden
    where DATE_SUB(now(), INTERVAL 3 MONTH)
    GROUP BY DATE_FORMAT(orden.fecha, '%m-%Y') 
    ORDER BY DATE_FORMAT(orden.fecha, '%m-%Y') DESC

    con filtro 
    SELECT SUM(detalle_orden.cantidad*detalle_cantidad)
          ,DATE_FORMAT(orden.fecha, '%m-%Y') as fecha
    from orden
    join detalle_orden
    where DATE_SUB(now(), INTERVAL 3 MONTH)
    AND detalle_orden.idproducto=13
    GROUP BY DATE_FORMAT(orden.fecha, '%m-%Y') 
    ORDER BY DATE_FORMAT(orden.fecha, '%m-%Y') DESC
       */
    

      function total_ventas($objeto){
        if (!isset($objeto->meses)) {
            $objeto->meses = 3;
        }

        if (!isset($objeto->tendencias)) {
            $objeto->tendencias = false;
        }

        if (!isset($objeto->idproducto)) {
            $objeto->idproducto = 0;
        }

        if (!isset($objeto->canal)) {
            $objeto->canal = '';
        }

        if ($objeto->idproducto == 0) {

            $consulta = DB::table('orden')
                ->select(
                    DB::RAW('SUM(orden.total) as total')
                )
                ->whereRaw("orden.fecha>=DATE_SUB(now(), INTERVAL " . $objeto->meses . " MONTH)");

            if ($objeto->canal != '') {
                $consulta->where('orden.canal', $objeto->canal);
            }
        } else {

            $consulta = DB::table('orden')
                ->join('detalle_orden', 'detalle_orden.idorden', '=', 'orden.id')
                ->select(
                    DB::RAW('SUM(detalle_orden.precio*detalle_orden.cantidad) as total')
                )
                ->whereRaw("orden.fecha>=DATE_SUB(now(), INTERVAL " . $objeto->meses . " MONTH)")
                ->where('detalle_orden.idproducto', $objeto->idproducto);

            if ($objeto->canal != '') {
                $consulta->where('orden.canal', $objeto->canal);
            }
        }

        if ($objeto->tendencias) {
            $consulta->groupBy(
                DB::raw("DATE_FORMAT(orden.fecha, '%m-%Y')"),
                DB::raw("DATE_FORMAT(orden.fecha, '%Y-%m')")
            )
                ->orderBy(DB::raw("DATE_FORMAT(orden.fecha, '%Y-%m')"), "asc")
                ->addSelect(DB::raw("DATE_FORMAT(orden.fecha, '%m-%Y') as fecha"));
        }

        return $consulta->get();

      }
      /*
      consulta base 
      select orden.canal
           ,sum(orden.total)
    from orden 
    where orden.fecha>=DATE_SUB(now(),INTERVAL 3 MOTH )
    GROUP BY orden.canal 
    order by SUM(orden.total)



       select orden.canal
           ,sum(orden.total)
           ,DATE_FORMAT(orden.total,'%m-%y')
    from orden 
    where orden.fecha>=DATE_SUB(now(),INTERVAL 3 MOTH )
    GROUP BY orden.canal,DATE_FORMAT(orden.total,'%m-%y')
    order by DATE_FORMAT(orden.total,'%m-%y')

       */
      function tendencias_canal($objeto){
           if (!isset($objeto->meses)) {
            $objeto->meses=3;
           
        }

        if (!isset($objeto->tendencias)) {
            $objeto->tendencias=false;
           
        }
        //1-defino la consulta base 
        $consulta=DB::table('orden')
                        ->select(
                            DB::RAW('SUM(orden.total) as total')
                            ,"orden.canal"
                        )
                        ->whereRAW("orden.fecha>=DATE_SUB(now(), INTERVAL ".$objeto->meses." MONTH)")
                        ->groupBy("orden.canal");
                        //->orderBy(DB::RAW("SUM(orden.total) as total"),"asc");
        //2-configuro la consulta
        if($objeto->tendencias){
            $consulta->groupBy(DB::RAW( "DATE_FORMAT(orden.fecha, '%m-%Y')"))
                      ->orderBY(DB::RAW( "DATE_FORMAT(orden.fecha, '%m-%Y')"),"desc")
                      ->addSelect(DB::RAW("DATE_FORMAT(orden.fecha, '%m-%Y') as fecha"));
        }
        return $consulta->get();

      }
      //Productos mas vendido
      //productos menos vendido
      //Tendencias por producto
      /*
      sin filtro
      SELECT SUM(orden.total)
      from orden
      Where DATE_SUB(now(), INTERVAL 3 MOTH )
     
      con filtro de producto
     SELECT SUM(orden.total.precio*detalle_cantidad)
      from orden
      join detalle_orden on detalle_orden.idorden=orden.id
      where detalle_orden.idproducto=1
      Where DATE_SUB(now(), INTERVAL 3 MOTH )




      SELECT producto.nombre
      ,SUM(detalle_orden.cantidad*detalle_orden.precio) AS total
    FROM detalle_orden
    JOIN producto ON detalle_orden.idproducto=producto.id
    JOIN orden ON orden.id=detalle_orden.idorden
    WHERE DATE_SUB(now(), INTERVAL 3 MONTH)
    GROUP BY producto.id
    ORDER BY SUM(detalle_orden.cantidad*detalle_orden.precio)

   


       */

      function ventas_productos($objeto){
          if (!isset($objeto->meses)) {
            $objeto->meses=3;
           
        }
         if (!isset($objeto->tendencias)) {
            $objeto->tendencias=false;
           
        }
         if (!isset($objeto->idproducto)) {
            $objeto->idproducto=0;
           
        }
        
       $consulta=DB::table('orden')
                 ->join('detalle_orden','detalle_orden.idorden','=','orden.id')
                 ->join('producto','detalle_orden.idproducto','=','producto.id')
                 ->select(
                    "producto.nombre"
                    ,DB::RAW("SUM(detalle_orden.cantidad*detalle_orden.precio) AS total")
                 )
                 ->whereRaw("orden.fecha>=DATE_SUB(now(), INTERVAL ".$objeto->meses." MONTH)")
                 ->groupBy("producto.id")
                 ->orderByRaw("SUM(detalle_orden.cantidad*detalle_orden.precio) desc");


        if($objeto->tendencias){
            $consulta->groupBy(DB::RAW( "DATE_FORMAT(orden.fecha, '%m-%Y')"))
                      ->orderByRaw( "DATE_FORMAT(orden.fecha, '%m-%Y')  asc")
                      ->addSelect(DB::RAW("DATE_FORMAT(orden.fecha, '%m-%Y') as fecha"));
        }
        if($objeto->idproducto!=0){
            $consulta->where("producto.id",$objeto->idproducto);
        }
        return $consulta->get();

      }
      /*
      sin filtros de clientes
select categoría.nombre
       ,sum(detalle_orden.precio*detalle_orden.cantidad)
        from orden
        join detalle_orden on orden.id=detalle_orden.idorden
        join producto on producto.id=detalle_orden.idproducto
        join categoría on categoría.id=producto.categoria
        join cliente on orden.idcliente=cliente.id
        where DATE_SUB(now(), INTERVAL 3 MONTH)
        and cliente.genero='mujer
    con filtros de clientes
    
select categoría.nombre
       ,sum(detalle_orden.precio*detalle_orden.cantidad)
    from orden
    join detalle_orden on orden.id=detalle_orden.idorden
    join producto on producto.id=detalle_orden.idproducto
    join categoría on categoría.id=producto.categoria
    join cliente on orden.idcliente=cliente.id
    where DATE_SUB(now(), INTERVAL 3 MONTH)
    and cliente.genero='mujer


       */
      function total_categorias($objeto){
        if(!isset($objeto->genero))
            $objeto->genero='';

         if (!isset($objeto->meses)) {
            $objeto->meses=3;
           
        }
         $consulta=DB::table('orden')
                 ->join('detalle_orden','detalle_orden.idorden','=','orden.id')
                 ->join('producto','detalle_orden.idproducto','=','producto.id')
                 ->join('categoria','categoria.id','=','producto.categoria')
                 ->select(
                    'categoria.nombre'
                            ,DB::RAW("SUM(detalle_orden.cantidad*detalle_orden.precio) AS total")
                 )
                 ->whereRaw("orden.fecha>=DATE_SUB(now(), INTERVAL ".$objeto->meses." MONTH)")
                 ->groupBy("categoria.nombre");

                 if($objeto->genero!=''){
                    $consulta->join('cliente','orden.idcliente','=','cliente.id')
                              ->where('cliente.genero',$objeto->genero);
                 }
                  return $consulta->get();

      }
      /*SELECT cliente.genero 
      ,COUNT(*) AS TOTAL
        FROM cliente 
        GROUP BY cliente.genero */
      function demografico_genero($objeto){
         if(!isset($objeto->idedad))
            $objeto->idedad=0;

         if (!isset($objeto->idocupacion)) {
            $objeto->idocupacion=0;
         }
     
        $consulta=DB::table('cliente')
                  ->select(
                    'cliente.genero'
                              ,DB::RAW("COUNT(*) AS total")
                  )
                  ->groupBy('cliente.genero');
            if($objeto->idedad!=0){
                    $consulta->where('cliente.idedad',$objeto->idedad);
                 }
                 if($objeto->idocupacion!=0){
                    $consulta->where('cliente.idocupacion',$objeto->idocupacion);
                 }

         return $consulta->get();
      }

      //demografico de edad por ocupacion

      function demografico_edad($objeto){
        if(!isset($objeto->idocupacion))
        $objeto->idocupacion=0;

    if(!isset($objeto->idgenero))
        $objeto->idgenero='';

    $consulta=DB::table('cliente')
                ->join('edad','cliente.idedad','=','edad.id')
                ->select(
                    'edad.nombre as edad',
                    DB::raw("COUNT(*) as total")
                )
                ->groupBy('edad.nombre','edad.id')
                ->orderBy('edad.id');

    if($objeto->idocupacion!=0){
        $consulta->where('cliente.idocupacion',$objeto->idocupacion);
    }

    if($objeto->idgenero!=''){
        $consulta->where('cliente.genero',$objeto->idgenero);
    }

    return $consulta->get();

      }
    function analisis_productos_genero($objeto){
        if(!isset($objeto->meses)){
            $objeto->meses=3;
        }
        if(!isset($objeto->genero)){
            $objeto->genero='';
        }
        $consulta=DB::table('orden')
            ->join('detalle_orden','detalle_orden.idorden','=','orden.id')
            ->join('producto','producto.id','=','detalle_orden.idproducto')
            ->join('cliente','cliente.id','=','orden.idcliente')
            ->select(
                'producto.nombre',
                DB::raw('SUM(detalle_orden.cantidad) as total')
            )
            ->whereRaw("orden.fecha>=DATE_SUB(NOW(), INTERVAL ".$objeto->meses." MONTH)")
            ->groupBy('producto.id','producto.nombre')
            ->orderBy('producto.nombre');
        if($objeto->genero!=''){
            $consulta->where('cliente.genero',$objeto->genero);
        }
        return $consulta->get();
    }
      
}