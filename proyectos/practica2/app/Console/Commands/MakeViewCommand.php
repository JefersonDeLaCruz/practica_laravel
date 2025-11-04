<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeViewCommand extends Command
{
    protected $signature = 'make:view {name} {--crud}';
    protected $description = 'Crea vistas base (CRUD) con Tailwind + DaisyUI y layout.base';

    public function handle()
    {
        $name = strtolower($this->argument('name'));
        $viewPath = resource_path("views/{$name}");

        if (!File::exists($viewPath)) {
            File::makeDirectory($viewPath, 0755, true);
        }

        if ($this->option('crud')) {
            $views = ['index', 'create', 'edit', 'show'];
            foreach ($views as $view) {
                $this->createCrudView($viewPath, $name, $view);
            }
            $this->info("✅ Vistas CRUD creadas en resources/views/{$name}/");
        } else {
            $this->createCrudView($viewPath, $name, 'index');
            $this->info("✅ Vista creada en resources/views/{$name}/index.blade.php");
        }
    }

    protected function createCrudView($path, $modelName, $viewName)
    {
        $modelTitle = ucfirst($modelName);
        $content = $this->getTemplateContent($modelTitle, $viewName, $modelName);
        File::put("{$path}/{$viewName}.blade.php", $content);
    }

    protected function getTemplateContent($title, $viewName, $model)
    {
        $variable = strtolower($model);
        $plural = \Illuminate\Support\Str::plural($variable);

        switch ($viewName) {

            // ===================================
            // INDEX
            // ===================================
            case 'index':
                $content = <<<'HTML'
@extends('layout.base')

@section('title', 'TITLE_PLACEHOLDER - Listado')

@section('content')
<div class="max-w-5xl mx-auto py-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-semibold">TITLE_PLACEHOLDER</h1>
        <a href="{{ route('MODEL_PLACEHOLDER.create') }}" class="btn btn-primary">Nuevo TITLE_PLACEHOLDER</a>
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
                @foreach($PLURAL_PLACEHOLDER as $VARIABLE_PLACEHOLDER)
                    <tr>
                        <td>{{ $VARIABLE_PLACEHOLDER->id }}</td>
                        <td>{{ $VARIABLE_PLACEHOLDER->nombre ?? '—' }}</td>
                        <td class="text-right space-x-1">
                            <a href="{{ route('MODEL_PLACEHOLDER.show', $VARIABLE_PLACEHOLDER) }}" class="btn btn-sm btn-info">Ver</a>
                            <a href="{{ route('MODEL_PLACEHOLDER.edit', $VARIABLE_PLACEHOLDER) }}" class="btn btn-sm btn-accent">Editar</a>
                            <form action="{{ route('MODEL_PLACEHOLDER.destroy', $VARIABLE_PLACEHOLDER) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-error" onclick="return confirm('¿Eliminar este registro?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
HTML;
                return str_replace(
                    ['TITLE_PLACEHOLDER', 'MODEL_PLACEHOLDER', 'PLURAL_PLACEHOLDER', 'VARIABLE_PLACEHOLDER'],
                    [$title, $model, $plural, $variable],
                    $content
                );

            // ===================================
            // CREATE
            // ===================================
            case 'create':
                $content = <<<'HTML'
@extends('layout.base')

@section('title', 'Crear TITLE_PLACEHOLDER')

@section('content')
<div class="max-w-lg mx-auto py-6">
    <h1 class="text-2xl font-semibold mb-4">Crear TITLE_PLACEHOLDER</h1>

    <form action="{{ route('MODEL_PLACEHOLDER.store') }}" method="POST" class="card bg-base-100 p-6 space-y-4">
        @csrf

        <div>
            <label for="nombre" class="label">Nombre</label>
            <input type="text" name="nombre" id="nombre" placeholder="Ingrese nombre" class="input input-bordered w-full">
        </div>

        <div class="flex justify-end gap-2">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('MODEL_PLACEHOLDER.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection
HTML;
                return str_replace(
                    ['TITLE_PLACEHOLDER', 'MODEL_PLACEHOLDER'],
                    [$title, $model],
                    $content
                );

            // ===================================
            // EDIT
            // ===================================
            case 'edit':
                $content = <<<'HTML'
@extends('layout.base')

@section('title', 'Editar TITLE_PLACEHOLDER')

@section('content')
<div class="max-w-lg mx-auto py-6">
    <h1 class="text-2xl font-semibold mb-4">Editar TITLE_PLACEHOLDER</h1>

    <form action="{{ route('MODEL_PLACEHOLDER.update', $MODEL_PLACEHOLDER) }}" method="POST" class="card bg-base-100 p-6 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="nombre" class="label">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="{{ $MODEL_PLACEHOLDER->nombre }}" class="input input-bordered w-full">
        </div>

        <div class="flex justify-end gap-2">
            <button type="submit" class="btn btn-accent">Actualizar</button>
            <a href="{{ route('MODEL_PLACEHOLDER.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection
HTML;
                return str_replace(
                    ['TITLE_PLACEHOLDER', 'MODEL_PLACEHOLDER'],
                    [$title, $model],
                    $content
                );

            // ===================================
            // SHOW
            // ===================================
            case 'show':
                $content = <<<'HTML'
@extends('layout.base')

@section('title', 'Detalles de TITLE_PLACEHOLDER')

@section('content')
<div class="max-w-lg mx-auto py-6">
    <h1 class="text-2xl font-semibold mb-4">Detalles de TITLE_PLACEHOLDER</h1>

    <div class="card bg-base-100 shadow-sm p-6 space-y-2">
        <p><span class="font-semibold">ID:</span> {{ $MODEL_PLACEHOLDER->id }}</p>
        <p><span class="font-semibold">Nombre:</span> {{ $MODEL_PLACEHOLDER->nombre ?? '—' }}</p>
    </div>

    <div class="mt-4">
        <a href="{{ route('MODEL_PLACEHOLDER.index') }}" class="btn btn-outline">Volver</a>
    </div>
</div>
@endsection
HTML;
                return str_replace(
                    ['TITLE_PLACEHOLDER', 'MODEL_PLACEHOLDER'],
                    [$title, $model],
                    $content
                );

            default:
                return "<!-- Vista no definida -->";
        }
    }
}
