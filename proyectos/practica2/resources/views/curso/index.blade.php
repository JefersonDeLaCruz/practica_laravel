@extends('layout.base')

@section('title', 'Curso - Listado')

@section('content')
<div class="max-w-5xl mx-auto py-6">
    @if (session("success"))
    <div>
        <h1 class="text-green-400">{{ session('success') }}</h1>
    </div>
    @endif
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-semibold">Curso</h1>
        <a href="{{ route('curso.create') }}" class="btn btn-primary">Nuevo Curso</a>
    </div>

    <div class="overflow-x-auto bg-base-100 rounded-box shadow-sm">
        <table class="table w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Capacidad</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cursos as $curso)
                    <tr>
                        <td>{{ $curso->id }}</td>
                        <td>{{ $curso->nombreCurso ?? '—' }}</td>
                        <td>{{ $curso->capacidad ?? '—' }}</td>
                        <td class="text-right space-x-1">
                            <a href="{{ route('curso.show', $curso) }}" class="btn btn-sm btn-info">Ver</a>
                            <a href="{{ route('curso.edit', $curso) }}" class="btn btn-sm btn-accent">Editar</a>
                            <form action="{{ route('curso.destroy', $curso) }}" method="POST" class="inline">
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