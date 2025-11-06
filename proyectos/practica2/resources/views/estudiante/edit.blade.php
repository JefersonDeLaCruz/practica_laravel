@extends('layout.base')

@section('title', 'Editar Estudiante')

@section('content')
<div class="max-w-lg mx-auto py-6">
    <h1 class="text-2xl font-semibold mb-4">Editar Estudiante</h1>

    <form action="{{ route('estudiante.update', $estudiante) }}" method="POST" class="card bg-base-100 p-6 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="nombre" class="label">Nombre</label>
            <input type="text" name="nombreEstudiante" id="" value="{{ $estudiante->nombreEstudiante }}" class="input input-bordered w-full">
        </div>
        <div>
            <label for="" class="label">Nombre</label><br>
            <select name="curso_id" id="" class="select w-full">
                @foreach ($cursos as $curso)
                    <option value="{{ $curso->id }}">{{ $curso->nombreCurso }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end gap-2">
            <button type="submit" class="btn btn-accent">Actualizar</button>
            <a href="{{ route('estudiante.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection