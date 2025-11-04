<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use Illuminate\Http\Request;

class DepartamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $departamentos = Departamento::all();
        return view('departamento.index', compact('departamentos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('departamento.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        //paso 1 para guardar primero validar lo que viene en request
        //aquie dentro del validate el nombre del campo debe coincidir tanto en el name del form
        //como en el fillable
        $validated = $request->validate([
            'nombreDepartamento' => 'required|string|max:255',
        ]);

        //paso 2 guardar
        Departamento::create($validated);

        return redirect()->route('departamento.index')->with('success', 'Departamento creado con exito');
    }

    /**
     * Display the specified resource.
     */
    public function show(Departamento $departamento)
    {
        //
        return view('departamento.show', compact('departamento'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Departamento $departamento)
    {
        //
        return view('departamento.edit', compact('departamento'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Departamento $departamento)
    {
        //
        $validated = $request->validate([
            'nombreDepartamento' => 'required|string|max:255',
        ]);

        $departamento->update($validated);

        return redirect()->route('departamento.index')->with('success', "Nombre departamento actualizado con exito");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Departamento $departamento)
    {
        //
        // Departamento::destroy($departamento->id);
        $departamento->delete();
        return redirect()->route('departamento.index')->with('success', "Reg eliminado correctamente");
    }
}
