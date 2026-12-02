<?php

use App\Http\Controllers\MiembroController;
use App\Http\Controllers\IngresoController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\EgresoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('miembros.index');
    }

    return redirect()->route('login');
})->name('home');

Route::get('/ingresos', [IngresoController::class, 'index'])
    ->name('ingresos.index');

Route::get('/ingresos/create', [IngresoController::class, 'create'])
    ->name('ingresos.create');

Route::post('/ingresos', [IngresoController::class, 'store'])
    ->name('ingresos.store');

Route::patch('/ingresos/{ingreso}/anular', [IngresoController::class, 'anular'])
    ->name('ingresos.anular');

Route::get('/miembros', [MiembroController::class, 'index'])
    ->name('miembros.index');

Route::get('/miembros/create', [MiembroController::class, 'create'])
    ->name('miembros.create');

Route::post('/miembros', [MiembroController::class, 'store'])
    ->name('miembros.store');

Route::get('/miembros/{miembro}/edit', [MiembroController::class, 'edit'])
    ->name('miembros.edit');

Route::put('/miembros/{miembro}', [MiembroController::class, 'update'])
    ->name('miembros.update');

Route::delete('/miembros/{miembro}', [MiembroController::class, 'destroy'])
    ->name('miembros.destroy');

Route::get('/egresos', [EgresoController::class, 'index'])
    ->name('egresos.index');

Route::get('/egresos/create', [EgresoController::class, 'create'])
    ->name('egresos.create');

Route::post('/egresos', [EgresoController::class, 'store'])
    ->name('egresos.store');

Route::patch('/egresos/{egreso}/anular', [EgresoController::class, 'anular'])
    ->name('egresos.anular');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
