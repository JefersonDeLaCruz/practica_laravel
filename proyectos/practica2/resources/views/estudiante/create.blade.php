@extends('layout.base')

@section('title', 'Crear Estudiante')

@section('content')
<div class="max-w-lg mx-auto py-6">
    <h1 class="text-2xl font-semibold mb-4">Crear Estudiante</h1>

    <form action="{{ route('estudiante.store') }}" method="POST" class="card bg-base-100 p-6 space-y-4">
        @csrf

        <div>
            <label for="nombre" class="label">Nombre del estudiante</label>
            <input type="text" name="nombreEstudiante" id="nombreEstudiante" placeholder="Ingrese nombre del estudent" class="input input-bordered w-full">
        </div>

        <div>
            <label for="nombre" class="label">Curso a inscribir</label><br>
            <select class="select w-full" name="curso_id" id="">
                @foreach ($cursos as $curso)
                    <option value="{{ $curso->id }}"> {{ $curso->nombreCurso }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end gap-2">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('estudiante.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection