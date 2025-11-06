<?php

use App\Http\Controllers\CursoController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\ProductoController;
use App\Models\Departamento;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Route::get('/departamento', [DepartamentoController::class, 'index'])->name('departamento');


Route::resource('/departamento', DepartamentoController::class);

Route::resource('/empleado', EmpleadoController::class);

Route::resource('/producto', ProductoController::class);

Route::resource('/curso', CursoController::class);

Route::resource('/estudiante', EstudianteController::class);