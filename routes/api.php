<?php
use App\Http\Controllers\CoffeeshopController;

// routes/api.php
Route::post('/guardar_orden/save',[CoffeeshopController::class, 'guardar_orden']);

?>