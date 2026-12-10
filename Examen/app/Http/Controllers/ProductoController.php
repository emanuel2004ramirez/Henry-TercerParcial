<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
  
    public function index()
    {
        $productos = Producto::paginate(10); 
        return response()->json($productos);
    }
   

    //mostrar splo un producto por su id
    public function show(int $id)
    {
        $producto = Producto::findOrFail($id);
        return response()->json($producto);
    }
   

    //Metodo para crear un nuevo producto
    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:20|unique:productos',
            'nombre' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',           
        'stock' => 'required|integer|min:0',

        ]); 
        $producto = Producto::create($request->all());
        return response()->json($producto, 201);
    }

    //Metodo para actualizar un producto existente
    public function update(Request $request,int  $id)
    {
        $producto = Producto::findOrFail($id);
        $request->validate([
            'codigo' => 'required|string|max:20|unique:productos,codigo,' . $producto->id,
            'nombre' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',        
        ]);
        $producto->update($request->all());
        return response()->json($producto); 
    }


    //Metodo para eliminar un producto existente
    public function destroy(int $id)
    {
        $producto = Producto::findOrFail($id);          
        $producto->delete();
        return response()->json(['message' => 'Producto eliminado exitosamente']);    
    }
}
