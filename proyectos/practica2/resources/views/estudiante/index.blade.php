@extends('layout.base')

@section('title', 'Estudiante - Listado')

@section('content')
<div class="max-w-5xl mx-auto py-6">
    @if (session("success"))
    <div>
        <h1 class="text-green-400">{{ session('success') }}</h1>
    </div>
    @endif
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-semibold">Estudiante</h1>
        <a href="{{ route('estudiante.create') }}" class="btn btn-primary">Nuevo Estudiante</a>
    </div>

    <div class="overflow-x-auto bg-base-100 rounded-box shadow-sm">
        <table class="table w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Curso</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($estudiantes as $estudiante)
                    <tr>
                        <td>{{ $estudiante->id }}</td>
                        <td>{{ $estudiante->nombreEstudiante ?? '—' }}</td>
                        <td>{{ $estudiante->curso->nombreCurso ?? '—' }}</td>
                        <td class="text-right space-x-1">
                            <a href="{{ route('estudiante.show', $estudiante) }}" class="btn btn-sm btn-info">Ver</a>
                            <a href="{{ route('estudiante.edit', $estudiante) }}" class="btn btn-sm btn-accent">Editar</a>
                            <form action="{{ route('estudiante.destroy', $estudiante) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-error" onclick="return confirm('¿Eliminar este registro?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection