<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


function hola(){
    dd('hola');
}
function hoy($formato='Y-m-d H:i:s'){
    date_default_timezone_set("America/Merida");
    return date($formato);
}
function dame_usuario(){
    return Auth::user();
}
function valida_permiso_usuario($cvepermiso){
    $permiso-DB::table('usuario');
}