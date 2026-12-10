<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    //usando fillable para proteger contra asignacion masiva
    protected $fillable = [
        'codigo',
        'nombre',
        'precio',   
        'stock'    
    ];
}
