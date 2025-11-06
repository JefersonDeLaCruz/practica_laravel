<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $estudiantes = Estudiante::all();

        return view('estudiante.index', compact('estudiantes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $cursos = Curso::all();

        return view('estudiante.create', compact('cursos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'nombreEstudiante' => "required|string|max:100",
            'curso_id' => 'required|exists:cursos,id'
        ]);

        Estudiante::create($validated);

        return redirect()->route('estudiante.index')->with("success", "Estudiante creado con exito");
    }

    /**
     * Display the specified resource.
     */
    public function show(Estudiante $estudiante)
    {
        //
        return view('estudiante.show', compact('estudiante'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Estudiante $estudiante)
    {
        //
        $cursos = Curso::all();
        return view('estudiante.edit', compact('cursos', "estudiante"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Estudiante $estudiante)
    {
        //
         $validated = $request->validate([
            'nombreEstudiante' => "required|string|max:100",
            'curso_id' => 'required|exists:cursos,id'
        ]);

        Estudiante::create($validated);

        return redirect()->route('estudiante.index')->with("success", "Estudiante actualizado con exito");
    }
    
    /**
     * Remove the specified resource from storage.
    */
    public function destroy(Estudiante $estudiante)
    {
        //
        $estudiante->delete();
        
        return redirect()->route('estudiante.index')->with("success", "Estudiante eliminado con exito");
    }
}
