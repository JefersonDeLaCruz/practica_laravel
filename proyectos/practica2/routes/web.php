<?php

use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\EmpleadoController;
use App\Models\Departamento;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Route::get('/departamento', [DepartamentoController::class, 'index'])->name('departamento');


Route::resource('/departamento', DepartamentoController::class);

Route::resource('/empleado', EmpleadoController::class);