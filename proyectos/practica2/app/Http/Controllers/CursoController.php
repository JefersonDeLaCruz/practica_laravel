<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $cursos = Curso::all();

        return view('curso.index', compact('cursos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('curso.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'nombreCurso' => "required|string|max:100",
            "capacidad" => 'required|integer|min:10|max:50'
        ]);

        Curso::create($validated);

        return redirect()->route('curso.index')->with('success', "Curso creado con exito");
    }

    /**
     * Display the specified resource.
     */
    public function show(Curso $curso)
    {
        //
        return view('curso.show', compact('curso'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Curso $curso)
    {
        //
        return view('curso.edit', compact('curso'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Curso $curso)
    {
        //
         $validated = $request->validate([
            'nombreCurso' => "required|string|max:100",
            "capacidad" => 'required|integer|min:10|max:50'
        ]);

        $curso->update($validated);

        return redirect()->route('curso.index')->with('success', "Curso creado con exito");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Curso $curso)
    {
        //
        $cursoEliminado = $curso->nombreCurso;

        $curso->delete();

        return redirect()->route('curso.index')->with('success', "Curso {$cursoEliminado} eliminado con exito");
    }
}
