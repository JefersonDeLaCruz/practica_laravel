@extends('layout.base')

@section('title', 'Departamento - Listado')

@section('content')


    <div class="max-w-5xl mx-auto py-6">
        @if (session('success'))
            <h1 class="text-2xl text-green-500">{{ session('success') }}</h1>
        @endif
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-semibold">Departamento</h1>
            <a href="{{ route('departamento.create') }}" class="btn btn-primary">Nuevo Departamento</a>
        </div>

        <div class="overflow-x-auto bg-base-100 rounded-box shadow-sm">
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($departamentos as $departamento)
                        <tr>
                            <td>{{ $departamento->id }}</td>
                            <td>{{ $departamento->nombreDepartamento ?? '—' }}</td>
                            <td class="text-right space-x-1">
                                <a href="{{ route('departamento.show', $departamento) }}" class="btn btn-sm btn-info">Ver</a>
                                <a href="{{ route('departamento.edit', $departamento) }}"
                                    class="btn btn-sm btn-accent">Editar</a>
                                <form action="{{ route('departamento.destroy', $departamento) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-error"
                                        onclick="return confirm('¿Eliminar este registro?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection