<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Logistica\RecursoController;
use App\Http\Controllers\Logistica\OrdenController;

// Agrupamos las rutas de logística. 
// Nota: Aquí asumimos que tienes un middleware llamado 'role' (o similar) para verificar el rol.
/* Route::middleware(['auth', 'role:logistica'])->prefix('logistica')->name('logistica.')->group(function () {
    
    // Su página de inicio / Dashboard
    Route::get('/dashboard', function () {
        return view('logistica.dashboard');
    })->name('dashboard');

    // Ruta para ver la tabla del inventario de bienes (GET)
    Route::get('/recursos', [RecursoController::class, 'index'])->name('recursos.index');
    
    // Ruta para actualizar la sucursal y el estado (PUT)
    Route::put('/recursos/{recurso}', [RecursoController::class, 'update'])->name('recursos.update');
    
    // --- NUEVAS RUTAS DE ÓRDENES (Solo Lectura) ---
    Route::get('/ordenes', [OrdenController::class, 'index'])->name('ordenes.index');
    Route::get('/ordenes/{id}', [OrdenController::class, 'show'])->name('ordenes.show');
}); */