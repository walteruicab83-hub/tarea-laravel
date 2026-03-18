<?php

use App\Http\Controllers\DbupController;
use App\Models\Monstruo;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\CoffeeshopController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ExtraController;
use App\Http\Controllers\TamanioController;
use App\Http\Controllers\CategoriaExtraController;
use App\Http\Controllers\DashBoardController;
use App\Http\Controllers\OcupacionController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\EdadController;






Route::get('/', function () {
    return view('welcome');
});


Route::get('/signup', [SignupController::class, 'show'])->name('signup.show');
Route::post('/signup', [SignupController::class, 'register'])->name('signup.register');



 
//Route::group(['middleware' => 'auth'], function (){
    // Rutas de partidas1
    Route::get('/venta', [CoffeeshopController::class, 'venta']);
     Route::get('/venta/productos', [CoffeeshopController::class, 'productos']) ->name('venta.productos');
      Route::get('/venta/categorias', [CoffeeshopController::class, 'categorias']) ->name('venta.categorias');
      Route::get('/venta/tamanios', [CoffeeshopController::class, 'tamanios']) ->name('venta.tamanios');
      //Route::post('/guardar_orden/save', [CoffeeshopController::class, 'save']) ->name('guardar_orden.save');
      
     // Rutas de usuario
    Route::get('/usuario', [UsuarioController::class, 'index'])->name('usuario');
    Route::get('/usuario/formulario/{id?}', [UsuarioController::class, 'formulario'])->name('usuario.formulario');
    Route::post('/usuario/save', [UsuarioController::class, 'save'])->name('usuario.save');
      

    //Route::post('/partidas/save', [PartidasController::class, 'save'])->name('partidas.save');
    // rutas de partidas1
       //Catalogo tipo de Categorias extras
    Route::get('/categoriaExtra', [CategoriaExtraController::class, 'categoriaExtra'])->name ('categoriaExtra');
    Route::get('categoriaExtra/formulario/{id?}', [CategoriaExtraController::class, 'formulario'])->name ('categoriaExtra.formulario');
    Route::post('categoriaExtra/guardar', [CategoriaExtraController::class, 'guardar'])->name ('categoriaExtra.guardar');
    //Catalogo tipo de Categorias extras
    Route::get('/extra', [ExtraController::class, 'extra'])->name ('extra');
    Route::get('extra/formulario/{id?}', [ExtraController::class, 'formulario'])->name ('extra.formulario');
    Route::post('extra/guardar', [ExtraController::class, 'guardar'])->name ('extra.guardar');

  
    // Catalogo tipo de Productos
    Route::get('/producto', [ProductoController::class, 'producto'])->name('producto');
    Route::get('producto/formulario/{id?}', [ProductoController::class, 'formulario'])->name('producto.formulario');
    Route::post('producto/guardar', [ProductoController::class, 'guardar'])->name('producto.guardar');
    
    // Catalogo tipo de Productos
    Route::get('/categoria', [CategoriaController::class, 'categoria'])->name('categoria');
    Route::get('categoria/formulario/{id?}', [CategoriaController::class, 'formulario'])->name('categoria.formulario');
    Route::post('categoria/guardar', [CategoriaController::class, 'guardar'])->name('categoria.guardar');

    Route::get('/tamanio', [TamanioController::class, 'tamanio'])->name ('tamanio');
    Route::get('tamanio/formulario/{id?}', [TamanioController::class, 'formulario'])->name ('tamanio.formulario');
    Route::post('tamanio/guardar', [TamanioController::class, 'guardar'])->name ('tamanio.guardar');
    //Catalogo tipo de Tamanios

     //para crear usuarios y clientes 
    Route::get('/dbup/cliente', [DbupController::class, 'clientes'])->name ('dbup/cliente');
     //para poder crear orden feticias 
     Route::get('/dbup/orden', [DbupController::class, 'orden'])->name ('dbup/orden');

     //
      Route::match(['GET','POST'], '/dashBoard/ventas', [DashBoardController::class, 'total_ventas'])->name ('dashBoard.total_ventas');
      Route::match(['GET','POST'], '/dashBoard/ventas/categoria', [DashBoardController::class, 'total_ventas_categoria'])->name ('dashBoard.total_ventas_categoria');
      Route::get('/dashBoard/ventas/canal', [DashBoardController::class, 'total_ventas_canal'])->name ('dashBoard.total_ventas_canal');
      Route::get('/dashBoard/ventas/productos', [DashBoardController::class, 'total_ventas_productos'])->name ('dashBoard.total_ventas_productos');
    //ruta de dasboard
    Route::get('/dashboard', [DashBoardController::class, 'index'])->name ('index');

    // Route::get('/dashBoard/demografico/genero', [DashBoardController::class, 'demografico_genero'])->name ('dashBoard.demografico_genero');
     //ruta de genero y ocupacion
     Route::match(['GET','POST'], '/dashBoard/demografico/genero', [DashBoardController::class, 'demografico_genero'])->name ('dashBoard.demografico_genero');
    //ruta de demografico de edad * genero
     Route::match(['GET','POST'], '/dashBoard/demografico/genero/edad', [DashBoardController::class, 'demografico_genero_edad'])->name ('dashBoard.demografico_genero_edad');
    
    
    //rutas del analisis producto x genero
    Route::match(['GET','POST'], '/dashBoard/analisis/producto_genero', [DashBoardController::class, 'analisis_productos_genero'])->name ('dashBoard.analisis_productos_genero');

   //ruta de catalogo de ocupaciones
    Route::get('/ocupacion', [OcupacionController::class, 'index'])->name('ocupacion');
    Route::get('/ocupacion/formulario/{id?}', [OcupacionController::class, 'formulario'])->name('ocupacion.formulario');
    Route::post('/ocupacion/save', [OcupacionController::class, 'save'])->name('ocupacion.save');

    //rutas de catalogo de roles
    Route::get('/rol', [RolController::class, 'index'])->name('rol');
    Route::get('/rol/formulario/{id?}', [RolController::class, 'formulario'])->name('rol.formulario');
    Route::post('/rol/save', [RolController::class, 'save'])->name('rol.save');

    //rutas de catalogo de edad
 Route::get('/edad', [EdadController::class, 'index'])->name('edad');
    Route::get('/edad/formulario/{id?}', [EdadController::class, 'formulario'])->name('edad.formulario');
    Route::post('/edad/save', [EdadController::class, 'save'])->name('edad.save');
    




    

//});



    
   




// Rutas de login

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.perform');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


