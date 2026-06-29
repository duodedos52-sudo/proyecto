<?php

use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas del Punto de Venta
|--------------------------------------------------------------------------
*/

// Autenticación (público)
Route::middleware('guest')->group(function () {
    Route::get('/ingresar', [AutenticacionController::class, 'mostrarIngreso'])->name('login');
    Route::post('/ingresar', [AutenticacionController::class, 'ingresar']);
});

Route::post('/salir', [AutenticacionController::class, 'salir'])
    ->middleware('auth')
    ->name('logout');

// Aplicación (requiere sesión iniciada)
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('panel'));
    Route::get('/panel', [PanelController::class, 'indice'])->name('panel');

    // Productos: agregar, consultar, editar
    Route::get('/productos',                   [ProductoController::class, 'indice'])->name('productos.indice');
    Route::get('/productos/crear',             [ProductoController::class, 'crear'])->name('productos.crear');
    Route::post('/productos',                  [ProductoController::class, 'guardar'])->name('productos.guardar');
    Route::get('/productos/{producto}/editar', [ProductoController::class, 'editar'])->name('productos.editar');
    Route::put('/productos/{producto}',        [ProductoController::class, 'actualizar'])->name('productos.actualizar');
    Route::delete('/productos/{producto}',     [ProductoController::class, 'eliminar'])->name('productos.eliminar');

    // Punto de venta
    Route::get('/ventas/nueva',   [VentaController::class, 'nueva'])->name('ventas.nueva');
    Route::post('/ventas',        [VentaController::class, 'guardar'])->name('ventas.guardar');
    Route::get('/ventas',         [VentaController::class, 'historial'])->name('ventas.historial');
    Route::get('/ventas/{venta}', [VentaController::class, 'detalle'])->name('ventas.detalle');
});
