@extends('layout.base')

@section('title', 'Crear Empleado')

@section('content')
<div class="max-w-lg mx-auto py-6">
    <h1 class="text-2xl font-semibold mb-4">Crear Empleado</h1>

    <form action="{{ route('empleado.store') }}" method="POST" class="card bg-base-100 p-6 space-y-4">
        @csrf

        <div>
            <label for="nombreEmpleado" class="label">Nombre del Empleado</label>
            <input type="text" name="nombreEmpleado" id="nombreEmpleado" placeholder="Ingrese nombre del empleado" class="input input-bordered w-full" required>
        </div>

        <div>
            <label for="correoEmpleado" class="label">Correo del Empleado</label>
            <input type="email" name="correoEmpleado" id="correoEmpleado" placeholder="ejemplo@correo.com" class="input input-bordered w-full" required>
        </div>

        <div>
            <label for="departamento_id" class="label">Departamento</label>
            <select name="departamento_id" id="departamento_id" class="select select-bordered w-full" required>
                <option value="">Seleccione un departamento</option>
                @foreach($departamentos as $departamento)
                    <option value="{{ $departamento->id }}">{{ $departamento->nombreDepartamento }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end gap-2">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('empleado.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection