<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\OrdenReparacionController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\UsuarioController;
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

    // 1. Solo Administrador
    Route::middleware('rol:administrador')->group(function () {
        Route::resource('clientes', ClienteController::class)->only(['destroy']);
        Route::resource('vehiculos', VehiculoController::class)->only(['destroy']);
        Route::resource('productos', ProductoController::class)->only(['destroy']);
        Route::resource('ordenes', OrdenReparacionController::class)
            ->parameters(['ordenes' => 'orden'])
            ->only(['destroy']);
        Route::resource('ventas', VentaController::class)->only(['destroy']);

        Route::resource('tecnicos', TecnicoController::class)
            ->parameters(['tecnicos' => 'tecnico'])
            ->except(['destroy']);
        Route::patch('tecnicos/{tecnico}/estado', [TecnicoController::class, 'cambiarEstado'])
            ->name('tecnicos.estado');

        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['show']);
    });

    // 2. Administrador y Encargado de Ventas
    Route::middleware('rol:administrador,encargado_ventas')->group(function () {
        Route::resource('clientes', ClienteController::class)
            ->only(['create', 'store', 'edit', 'update']);

        Route::resource('vehiculos', VehiculoController::class)
            ->only(['create', 'store']);

        Route::resource('productos', ProductoController::class)
            ->only(['create', 'store', 'edit', 'update']);
        Route::post('productos/{producto}/movimientos', [ProductoController::class, 'registrarMovimiento'])
            ->name('productos.movimientos.store');

        Route::resource('ordenes', OrdenReparacionController::class)
            ->parameters(['ordenes' => 'orden'])
            ->only(['create', 'store']);
        Route::post('ordenes/{orden}/pagos', [OrdenReparacionController::class, 'registrarPago'])
            ->name('ordenes.pagos.store');

        Route::resource('ventas', VentaController::class)
            ->only(['create', 'store']);
        Route::post('ventas/{venta}/detalles', [VentaController::class, 'agregarDetalle'])
            ->name('ventas.detalles.store');
        Route::delete('ventas/{venta}/detalles/{detalle}', [VentaController::class, 'eliminarDetalle'])
            ->name('ventas.detalles.destroy');
    });

    // 3. Personal del Taller (Administrador, Técnico Mecánico y Encargado de Ventas)
    Route::middleware('rol:administrador,tecnico_mecanico,encargado_ventas')->group(function () {
        Route::resource('clientes', ClienteController::class)
            ->only(['index', 'show']);

        Route::resource('vehiculos', VehiculoController::class)
            ->only(['edit', 'update']);

        Route::resource('ordenes', OrdenReparacionController::class)
            ->parameters(['ordenes' => 'orden'])
            ->only(['edit', 'update']);
        Route::post('ordenes/{orden}/detalles', [OrdenReparacionController::class, 'agregarDetalle'])
            ->name('ordenes.detalles.store');
        Route::delete('ordenes/{orden}/detalles/{detalle}', [OrdenReparacionController::class, 'eliminarDetalle'])
            ->name('ordenes.detalles.destroy');
    });

    // 4. Ventas (solo Admin, Ventas y Cliente para ver sus propias compras; Técnico excluido)
    Route::middleware('rol:administrador,encargado_ventas,cliente')->group(function () {
        Route::resource('ventas', VentaController::class)
            ->only(['index', 'show']);
    });

    // 5. Lectura general (con filtrado por propietario dentro de los controladores para el rol cliente)
    Route::resource('vehiculos', VehiculoController::class)
        ->only(['index', 'show']);
    Route::resource('productos', ProductoController::class)
        ->only(['index', 'show']);
    Route::resource('ordenes', OrdenReparacionController::class)
        ->parameters(['ordenes' => 'orden'])
        ->only(['index', 'show']);
});