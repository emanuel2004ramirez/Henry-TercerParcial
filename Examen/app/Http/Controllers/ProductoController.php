<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    //metofdo para retornar todos los productos
    public function index()
    {
        $productos = Producto::all();
        return response()->json($productos);
    }
   
}
