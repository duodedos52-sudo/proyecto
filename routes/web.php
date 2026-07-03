<?php

use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\PortalClienteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Acceso: una sola página para iniciar sesión y una sola para registrarse.
| El sistema decide a dónde mandar a cada cuenta según su rol.
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/ingresar', [AutenticacionController::class, 'mostrarIngreso'])->name('login');
    Route::post('/ingresar', [AutenticacionController::class, 'ingresar']);

    Route::get('/registro', [RegistroController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [RegistroController::class, 'registrar'])->name('registro.guardar');

    Route::get('/verificar-correo', [RegistroController::class, 'mostrarVerificacion'])->name('verificar-correo');
    Route::post('/verificar-correo', [RegistroController::class, 'verificar'])->name('verificar-correo.confirmar');
    Route::post('/verificar-correo/reenviar', [RegistroController::class, 'reenviarCodigo'])->name('verificar-correo.reenviar');
});

Route::post('/salir', [AutenticacionController::class, 'salir'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Panel de staff (admin / empleado)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'staff'])->group(function () {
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
    Route::get('/ventas/exportar', [VentaController::class, 'exportar'])->name('ventas.exportar');
    Route::get('/ventas/{venta}', [VentaController::class, 'detalle'])->name('ventas.detalle');

    // Clientes (cuentas con saldo / credito) — administradas por el staff
    Route::get('/clientes',                  [ClienteController::class, 'indice'])->name('clientes.indice');
    Route::get('/clientes/buscar',           [ClienteController::class, 'buscarJson'])->name('clientes.buscar');
    Route::get('/clientes/crear',            [ClienteController::class, 'crear'])->name('clientes.crear');
    Route::post('/clientes',                 [ClienteController::class, 'guardar'])->name('clientes.guardar');
    Route::post('/clientes/recargar-todos',  [ClienteController::class, 'recargarTodos'])->name('clientes.recargarTodos');
    Route::get('/clientes/{cliente}/editar', [ClienteController::class, 'editar'])->name('clientes.editar');
    Route::put('/clientes/{cliente}',        [ClienteController::class, 'actualizar'])->name('clientes.actualizar');
    Route::delete('/clientes/{cliente}',     [ClienteController::class, 'eliminar'])->name('clientes.eliminar');
    Route::post('/clientes/{cliente}/recargar', [ClienteController::class, 'recargar'])->name('clientes.recargar');
});

// Administración de cuentas de staff (solo administradores)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/usuarios',                 [UsuarioController::class, 'indice'])->name('usuarios.indice');
    Route::get('/usuarios/crear',           [UsuarioController::class, 'crear'])->name('usuarios.crear');
    Route::post('/usuarios',                [UsuarioController::class, 'guardar'])->name('usuarios.guardar');
    Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'editar'])->name('usuarios.editar');
    Route::put('/usuarios/{usuario}',       [UsuarioController::class, 'actualizar'])->name('usuarios.actualizar');
    Route::delete('/usuarios/{usuario}',    [UsuarioController::class, 'eliminar'])->name('usuarios.eliminar');
});

/*
|--------------------------------------------------------------------------
| Portal del cliente ("Mi cuenta") — mismo login/registro de arriba,
| solo entran aquí las cuentas con rol "cliente".
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'cliente'])->group(function () {
    Route::get('/mi-cuenta', [PortalClienteController::class, 'panel'])->name('clientes-portal.panel');
    Route::get('/mi-cuenta/historial', [PortalClienteController::class, 'historial'])->name('clientes-portal.historial');
    Route::get('/mi-cuenta/comprar', [PortalClienteController::class, 'comprar'])->name('clientes-portal.comprar');
    Route::post('/mi-cuenta/comprar', [PortalClienteController::class, 'confirmarCompra'])->name('clientes-portal.comprar.confirmar');
    Route::post('/mi-cuenta/pagar-credito', [PortalClienteController::class, 'pagarCredito'])->name('clientes-portal.pagar-credito');
    Route::get('/mi-cuenta/compras/{venta}', [PortalClienteController::class, 'detalleCompra'])->name('clientes-portal.compra.detalle');
});
