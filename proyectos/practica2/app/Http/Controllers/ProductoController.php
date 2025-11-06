<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $productos = Producto::all();
        return view('producto.index', compact('productos'));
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
        $validated = $request->validate([
            'nombreProducto' => 'required|string|max:255',
            'precioProducto' => 'required|numeric|min:0.1|max:150',
            'stock' => 'required|integer|min:5|max:200',
        ]);

        Producto::create($validated);

        return redirect()->route('producto.index')->with('success', "Producto agregado correctamente");
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        //
        return view('producto.show', compact('producto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
    {
        //
        return view('producto.edit', compact('producto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        //
        $validated = $request->validate([
            
            'nombreProducto' => 'required|string|max:255',
        ]);

        $producto->update($validated);

        return redirect()->route('producto.index')->with('success', 'Registro actualizado con exito');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        //
        $producto->delete();

        return redirect()->route('producto.index')->with('success', 'Registro eliminado con exito');
    }
}
