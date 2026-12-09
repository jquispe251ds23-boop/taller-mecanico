<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\OrdenReparacionController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

// Solo para quien NO ha iniciado sesión
Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Solo para quien SÍ inició sesión
Route::middleware('auth')->group(function () {
    Route::get('/', InicioController::class)->name('inicio');
    Route::post('/logout', [SesionController::class, 'destroy'])
        ->name('logout');

    Route::resource('clientes', ClienteController::class);

    Route::resource('tecnicos', TecnicoController::class)
        ->parameters(['tecnicos' => 'tecnico'])
        ->except(['destroy']);

    Route::patch('tecnicos/{tecnico}/estado', [TecnicoController::class, 'cambiarEstado'])
        ->name('tecnicos.estado');

    Route::resource('vehiculos', VehiculoController::class);

    Route::resource('productos', ProductoController::class);
    Route::post('productos/{producto}/movimientos', [ProductoController::class, 'registrarMovimiento'])
        ->name('productos.movimientos.store');

    Route::resource('ordenes', OrdenReparacionController::class)
        ->parameters(['ordenes' => 'orden']);

    Route::post('ordenes/{orden}/detalles', [OrdenReparacionController::class, 'agregarDetalle'])
        ->name('ordenes.detalles.store');
    Route::delete('ordenes/{orden}/detalles/{detalle}', [OrdenReparacionController::class, 'eliminarDetalle'])
        ->name('ordenes.detalles.destroy');

    Route::post('ordenes/{orden}/pagos', [OrdenReparacionController::class, 'registrarPago'])
        ->name('ordenes.pagos.store');

    Route::resource('ventas', VentaController::class)
        ->only(['index', 'create', 'store', 'show', 'destroy']);

    Route::post('ventas/{venta}/detalles', [VentaController::class, 'agregarDetalle'])
        ->name('ventas.detalles.store');
    Route::delete('ventas/{venta}/detalles/{detalle}', [VentaController::class, 'eliminarDetalle'])
        ->name('ventas.detalles.destroy');
});