<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Departamento;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $empleados = Empleado::all();
        return view('empleado.index', compact('empleados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //obtenemos todos los departamentos para el select
        $departamentos = Departamento::all();
        return view('empleado.create', compact('departamentos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validamos los datos del formulario
        $validated = $request->validate([
            'nombreEmpleado' => 'required|string|max:500',
            'correoEmpleado' => 'required|email|unique:empleados,correoEmpleado|max:500',
            'departamento_id' => 'required|exists:departamentos,id'
        ]);

        //creamos el empleado con los datos validados
        Empleado::create($validated);

        //redirigimos al index con un mensaje de exito
        return redirect()->route('empleado.index')->with('success', 'Empleado creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Empleado $empleado)
    {
        //cargamos la relacion del departamento para evitar consultas adicionales (N+1 problem)
        $empleado->load('departamento');
        
        return view('empleado.show', compact('empleado'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Empleado $empleado)
    {
        //obtenemos todos los departamentos para el select (igual que en create)
        $departamentos = Departamento::all();
        
        //pasamos el empleado Y los departamentos a la vista
        return view('empleado.edit', compact('empleado', 'departamentos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Empleado $empleado)
    {
        //validamos los datos, pero el correo puede ser el mismo del empleado actual
        $validated = $request->validate([
            'nombreEmpleado' => 'required|string|max:500',
            'correoEmpleado' => 'required|email|max:500|unique:empleados,correoEmpleado,' . $empleado->id,
            'departamento_id' => 'required|exists:departamentos,id'
        ]);

        //actualizamos el empleado con los datos validados
        $empleado->update($validated);

        //redirigimos al show del empleado con un mensaje de exito
        return redirect()->route('empleado.index', $empleado)->with('success', 'Empleado actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empleado $empleado)
    {
        //guardamos el nombre para mostrarlo en el mensaje
        $nombreEmpleado = $empleado->nombreEmpleado;
        
        //eliminamos el empleado
        $empleado->delete();
        
        //redirigimos al index con un mensaje de exito
        return redirect()->route('empleado.index')->with('success', "Empleado {$nombreEmpleado} eliminado exitosamente");
    }
}
