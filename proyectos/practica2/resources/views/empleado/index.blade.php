@extends('layout.base')

@section('title', 'Empleado - Listado')

@section('content')
<div class="max-w-5xl mx-auto py-6">
    @if (session('success'))
    <div>
        <h1 class="mx-auto text-2xl text-green-500 font-semibold"> {{ session('success') }}</h1>
    </div>
    @endif
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-semibold">Empleado</h1>
        <a href="{{ route('empleado.create') }}" class="btn btn-primary">Nuevo Empleado</a>
    </div>

    <div class="overflow-x-auto bg-base-100 rounded-box shadow-sm">
        <table class="table w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Departamento</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($empleados as $empleado)
                    <tr>
                        <td>{{ $empleado->id }}</td>
                        <td>{{ $empleado->nombreEmpleado ?? '—' }}</td>
                        <td>{{ $empleado->correoEmpleado ?? '—' }}</td>
                        <td>{{ $empleado->departamento_id ?? '—' }}</td>
                        <td class="text-right space-x-1">
                            <a href="{{ route('empleado.show', $empleado) }}" class="btn btn-sm btn-info">Ver</a>
                            <a href="{{ route('empleado.edit', $empleado) }}" class="btn btn-sm btn-accent">Editar</a>
                            <form action="{{ route('empleado.destroy', $empleado) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-error" onclick="return confirm('¿Estás seguro de eliminar a {{ $empleado->nombreEmpleado }}?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection