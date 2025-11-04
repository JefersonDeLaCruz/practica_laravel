@extends('layout.base')

@section('title', 'Detalles de Departamento')

@section('content')
<div class="max-w-lg mx-auto py-6">
    <h1 class="text-2xl font-semibold mb-4">Detalles de Departamento</h1>

    <div class="card bg-base-100 shadow-sm p-6 space-y-2">
        <p><span class="font-semibold">ID:</span> {{ $departamento->id }}</p>
        <p><span class="font-semibold">Nombre:</span> {{ $departamento->nombreDepartamento ?? '—' }}</p>
    </div>

    <div class="mt-4">
        <a href="{{ route('departamento.index') }}" class="btn btn-outline">Volver</a>
    </div>
</div>
@endsection