@extends('layout.base')

@section('title', 'Editar Departamento')

@section('content')
<div class="max-w-lg mx-auto py-6">
    <h1 class="text-2xl font-semibold mb-4">Editar Departamento</h1>

    <form action="{{ route('departamento.update', $departamento) }}" method="POST" class="card bg-base-100 p-6 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="nombre" class="label">nuevo Nombre</label>
            <input type="text" name="nombreDepartamento" id="nombreDepartamento" value="{{ $departamento->nombre }}" class="input input-bordered w-full">
        </div>

        <div class="flex justify-end gap-2">
            <button type="submit" class="btn btn-accent">Actualizar</button>
            <a href="{{ route('departamento.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection