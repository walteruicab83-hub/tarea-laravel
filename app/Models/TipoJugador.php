<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoJugador extends Model
{
    protected $table = 'tipo_jugador';
    public $timestamps = false;

    protected $fillable = ['nombre'];
}
