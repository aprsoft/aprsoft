<?php

use App\Http\Controllers\Central\TenantController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Página principal del sitio
Route::get('/', [TenantController::class, 'site'])->name('central.site');

//Dashboard central
Route::prefix('/panel')->group(function () {

    // Listar tenants
    Route::get('/', [TenantController::class, 'index'])->name('central.dashboard');

    // Crear tenant
    Route::get('/create', [TenantController::class, 'create'])->name('central.create');

    // Guardar tenant
    Route::post('/store', [TenantController::class, 'store'])->name('central.store');

    // Eliminar tenant
    Route::delete('/{tenant}', [TenantController::class, 'destroy'])->name('central.destroy');
});

// Perfil de usuario
    // Route::middleware('auth')->group(function () {
    //     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    //     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    //     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // });

// Auth
// require __DIR__.'/auth.php';
