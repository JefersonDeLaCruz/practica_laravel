@extends('layout.base')

@section('title', 'Crear Departamento')

@section('content')
<div class="max-w-lg mx-auto py-6">
    <h1 class="text-2xl font-semibold mb-4">Crear Departamento</h1>

    <form action="{{ route('departamento.store') }}" method="POST" class="card bg-base-100 p-6 space-y-4">
        @csrf

        <div>
            <label for="nombre" class="label">Nombre departamento</label>
            <input type="text" name="nombreDepartamento" id="nombreDepartamento" placeholder="Ingrese nombre departamento" class="input input-bordered w-full">
        </div>

        <div class="flex justify-end gap-2">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('departamento.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection