@extends('layout.base')

@section('title', 'Detalles de Estudiante')

@section('content')
<div class="max-w-lg mx-auto py-6">
    <h1 class="text-2xl font-semibold mb-4">Detalles de Estudiante</h1>

    <div class="card bg-base-100 shadow-sm p-6 space-y-2">
        <p><span class="font-semibold">ID:</span> {{ $estudiante->id }}</p>
        <p><span class="font-semibold">Nombre:</span> {{ $estudiante->nombreEstudiante ?? '—' }}</p>
        <p><span class="font-semibold">Curso inscrito:</span> {{ $estudiante->curso->nombreCurso ?? '—' }}</p>
        <p><span class="font-semibold">ID del curso inscrito:</span> {{ $estudiante->curso->id ?? '—' }}</p>
        <p><span class="font-semibold">Fecha de registro:</span> {{ $estudiante->created_at ?? '—' }}</p>
        <p><span class="font-semibold">Fecha de actualizacion del registro:</span> {{ $estudiante->updated_at ?? '—' }}</p>
    </div>

    <div class="mt-4">
        <a href="{{ route('estudiante.index') }}" class="btn btn-outline">Volver</a>
    </div>
</div>
@endsection