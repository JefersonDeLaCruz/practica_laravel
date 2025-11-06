@extends('layout.base')

@section('title', 'Detalles de Empleado')

@section('content')
<div class="max-w-lg mx-auto py-6">
    <h1 class="text-2xl font-semibold mb-4">Detalles de Empleado</h1>

    <div class="card bg-base-100 shadow-sm p-6 space-y-2">
        <p><span class="font-semibold">ID:</span> {{ $empleado->id }}</p>
        <p><span class="font-semibold">Nombre:</span> {{ $empleado->nombreEmpleado }}</p>
        <p><span class="font-semibold">Correo:</span> {{ $empleado->correoEmpleado }}</p>
        <p><span class="font-semibold">Departamento:</span> {{ $empleado->departamento->nombreDepartamento }}</p>
        <p><span class="font-semibold">Creado:</span> {{ $empleado->created_at->format('d/m/Y H:i') }}</p>
        <p><span class="font-semibold">Actualizado:</span> {{ $empleado->updated_at->format('d/m/Y H:i') }}</p>
    </div>

    <div class="mt-4">
        <a href="{{ route('empleado.index') }}" class="btn btn-outline">Volver</a>
    </div>
</div>
@endsection