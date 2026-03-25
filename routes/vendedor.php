<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Vendedor\VendedorClientesController;
use App\Http\Controllers\Vendedor\VendedorMensajesController;
use App\Http\Controllers\Vendedor\VendedorDashboardController;//dashboard
use App\Http\Controllers\Admin\ERPController;//controlador de ordenes de admin para reutilizarlo
use App\Http\Controllers\Admin\MiCuentaController;
use App\Http\Controllers\Admin\ReporteController;
use App\Http\Controllers\Admin\AdminUsuariosController;


Route::prefix('vendedor')
    ->middleware(['auth', 'active', 'role:vendedor'])
    ->name('vendedor.')
    ->group(function () {

        //Vista Clientes (Panel / Resumen)
        Route::get('/', [VendedorClientesController::class, 'index'])->name('panel');//inicio inicio carga vacía
        Route::get('/clientes', [VendedorClientesController::class, 'index'])->name('clientes.index');
        Route::get('/clientes/{user}', [VendedorClientesController::class, 'show'])->name('clientes.show');

        //Dashboard nueevo
        Route::get('/dashboard', [VendedorDashboardController::class, 'dashboard'])->name('dashboard');

        Route::get('/clientes/{user}/mensajes', [VendedorMensajesController::class, 'create'])->name('mensajes.create');
        Route::post('/clientes/{user}/mensajes', [VendedorMensajesController::class, 'store'])->name('mensajes.store');
        Route::get('/mensajes', [VendedorMensajesController::class, 'index'])->name('mensajes.index');

        //ordenes igual que en admin
        Route::get('/ordenes', [ERPController::class, 'indexOrdenes'])->name('ordenes.index');
        Route::get('/ordenes/crear', [ERPController::class, 'createOrden'])->name('ordenes.create');
        
        // ── ÓRDENES EMPRESARIALES (Vendedor) ──
        Route::get('/ordenes', [ERPController::class, 'index'])->name('ordenes.index');
        Route::get('/ordenes/crear', [ERPController::class, 'create'])->name('ordenes.create');
        Route::post('/ordenes', [ERPController::class, 'store'])->name('ordenes.store');
        Route::get('/ordenes/{orden}', [ERPController::class, 'show'])->name('ordenes.show');
        Route::put('/ordenes/{orden}/estado', [ERPController::class, 'updateEstado'])->name('ordenes.updateEstado');
        Route::post('/ordenes/{orden}/procesar', [ERPController::class, 'procesar'])->name('ordenes.procesar');
    });

Route::prefix('vendedor')
    ->middleware(['auth', 'active', 'role:vendedor'])
    ->name('vendedor.')
    ->group(function () {

        // ...tus rutas actuales...

        // ✅ Reutilizar Reportes
        Route::get('/reportes', [ReporteController::class, 'index'])
            ->name('reportes.index');

        // ✅ Reutilizar Usuarios
        Route::get('/usuarios', [AdminUsuariosController::class, 'index'])
            ->name('usuarios.index');

        Route::get('/usuarios/{user}', [AdminUsuariosController::class, 'show'])
            ->name('usuarios.show');

        // ✅ Reutilizar Mi Cuenta (Ajustes/Datos)
        Route::get('/mi-cuenta', [MiCuentaController::class, 'edit'])
            ->name('cuenta');

        Route::put('/mi-cuenta', [MiCuentaController::class, 'update'])
            ->name('cuenta.update');

        Route::put('/mi-cuenta/password', [MiCuentaController::class, 'password'])
            ->name('cuenta.password');

        Route::delete('/mi-cuenta', [MiCuentaController::class, 'destroy'])
            ->name('cuenta.destroy');
    });
