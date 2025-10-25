<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $productos= Producto::with('categoria')->get();
        return response()->json($productos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric',
            'categoria_id' => 'nullable|exists:categorias,id'
        ]);
        $productos = Producto::create($request->all());
        return response()->json($productos,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $productos = Producto::findOrfail($id);
        return response()->json($productos);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
          $productos = Producto::findOrfail($id);
          $productos = Producto::update($request->all());
          return response()->json($productos,200);
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

  public function create()
    {
        //

    }

}
