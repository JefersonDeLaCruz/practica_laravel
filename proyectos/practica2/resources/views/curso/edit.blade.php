@extends('layout.base')

@section('title', 'Editar Curso')

@section('content')
<div class="max-w-lg mx-auto py-6">
    <h1 class="text-2xl font-semibold mb-4">Editar Curso</h1>

    <form action="{{ route('curso.update', $curso) }}" method="POST" class="card bg-base-100 p-6 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="nombre" class="label">Nombre</label>
            <input type="text" name="nombreCurso" id="nombreCurso" value="{{ $curso->nombreCurso }}" class="input input-bordered w-full">
        </div>
        <div>
            <label for="nombre" class="label">Capacidad</label>
            <input type="text" name="capacidad" id="capacidad" value="{{ $curso->capacidad }}" class="input input-bordered w-full">
        </div>

        <div class="flex justify-end gap-2">
            <button type="submit" class="btn btn-accent">Actualizar</button>
            <a href="{{ route('curso.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection