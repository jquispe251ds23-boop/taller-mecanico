<?php

use App\Http\Controllers\ClienteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\VehiculoController;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('clientes', ClienteController::class);

Route::resource('tecnicos', TecnicoController::class)
    ->parameters(['tecnicos' => 'tecnico'])
    ->except(['destroy']);

Route::patch('tecnicos/{tecnico}/estado', [TecnicoController::class, 'cambiarEstado'])
    ->name('tecnicos.estado');

Route::resource('vehiculos', VehiculoController::class);