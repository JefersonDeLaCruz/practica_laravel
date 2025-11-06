@extends('layout.base')

@section('title', 'Detalles de Curso')

@section('content')
<div class="max-w-lg mx-auto py-6">
    <h1 class="text-2xl font-semibold mb-4">Detalles de Curso</h1>

    <div class="card bg-base-100 shadow-sm p-6 space-y-2">
        <p><span class="font-semibold">ID:</span> {{ $curso->id }}</p>
        <p><span class="font-semibold">Nombre:</span> {{ $curso->nombreCurso ?? '—' }}</p>
        <p><span class="font-semibold">Capacidad maxima:</span> {{ $curso->capacidad ?? '—' }}</p>
        <p><span class="font-semibold">Fecha de creacion:</span> {{ $curso->created_at ?? '—' }}</p>
        <p><span class="font-semibold">Ultima fecha de actualizacion:</span> {{ $curso->created_at ?? '—' }}</p>
    </div>

    <div class="mt-4">
        <a href="{{ route('curso.index') }}" class="btn btn-outline">Volver</a>
    </div>
</div>
@endsection