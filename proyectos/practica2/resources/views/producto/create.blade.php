@extends('layout.base')

@section('title', 'Crear Producto')

@section('content')
<div class="max-w-lg mx-auto py-6">
    <h1 class="text-2xl font-semibold mb-4">Crear Producto</h1>

    <form action="{{ route('producto.store') }}" method="POST" class="card bg-base-100 p-6 space-y-4">
        @csrf

        <div>
            <label for="nombre" class="label">Nombre Producto</label>
            <input type="text" name="nombreProducto" id="nombreProducto" placeholder="Ingrese nombre" class="input input-bordered w-full">
        </div>

        <div>
            <label for="nombre" class="label">Precio</label>
            <input type="text" name="precioProducto" id="precioProducto" placeholder="Ingrese precio" class="input input-bordered w-full">
        </div>

        <div>
            <label for="nombre" class="label">Stock inicial</label>
            <input type="text" name="stock" id="stock" placeholder="Ingrese stock" class="input input-bordered w-full">
        </div>

        <div class="flex justify-end gap-2">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('producto.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection