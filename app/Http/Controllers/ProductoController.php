<?php

namespace App\Http\Controllers;

use App\Models\Almacene;
use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Stock;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $productos = Producto::all();
       
        return view('producto.index', 
        [
            'productos' => $productos,
            
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('producto.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validatedData = $request->validate([
            'nombre' => 'required|alpha|max:50',
            'descripcion' => 'required|max:100',
            'cantidad' => 'required|integer:strict',
            'precio' => 'required|decimal:2'
        ]);

        $producto = new Producto;
        $producto->nombre = $validatedData['nombre'];
        $producto->descripcion = $validatedData['descripcion'];
        $producto->cantidad = $validatedData['cantidad'];
        $producto->precio = $validatedData['precio'];
        $producto->save();

        return view ('producto.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $producto = Producto::find($id);
        $almacenes = Almacene::all();
         return view('producto.edit', 
        [
            'producto' => $producto,
            'almacenes' => $almacenes
            
        ]);
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        
    }

    public function stock(Request $request)
    {
        //
        $validatedData = $request->validate([
            'producto' => 'required|integer:strict',
            'almacen' => 'required|integer:strict',
        ]);
        $stock = new Stock();
        
        
        $exists = Stock::where('almacen_id', '=', $validatedData['almacen'])->where('producto_id', '=',$validatedData['producto'])->first();

        if ($exists == null){
            $stock->almacen_id = $validatedData['almacen'];
            $stock->producto_id = $validatedData['producto'];
            $stock->save();
        }

       
        return view ('producto.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
