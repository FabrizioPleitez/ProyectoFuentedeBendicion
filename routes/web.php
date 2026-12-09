<?php

use App\Http\Controllers\MiembroController;
use App\Http\Controllers\IngresoController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\EgresoController;
use App\Http\Controllers\FinanceDashboardController;
use App\Http\Controllers\TransparencyController;
use App\Http\Controllers\FinancialAccountController;
use App\Http\Controllers\UserAccessController;
use App\Http\Controllers\AccountSecurityController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->hasPermission('dashboard.view') ? 'dashboard' : 'transparencia');
    }

    return redirect()->route('login');
})->name('home');

Route::middleware('auth')->group(function (): void {
    Route::get('/mi-cuenta/seguridad', [AccountSecurityController::class, 'edit'])->name('cuenta.seguridad');
    Route::put('/mi-cuenta/seguridad', [AccountSecurityController::class, 'update'])->name('cuenta.seguridad.update');
    Route::get('/transparencia', [TransparencyController::class, 'index'])->middleware('permission:transparency.view')->name('transparencia');
    Route::get('/dashboard', [FinanceDashboardController::class, 'index'])->middleware('permission:dashboard.view')->name('dashboard');
    Route::get('/finanzas/modulos', [FinanceDashboardController::class, 'modules'])->middleware('permission:modules.view')->name('finanzas.modulos');

    Route::get('/ingresos', [IngresoController::class, 'index'])->middleware('permission:income.view')->name('ingresos.index');
    Route::get('/ingresos/create', [IngresoController::class, 'create'])->middleware('permission:income.manage')->name('ingresos.create');
    Route::post('/ingresos', [IngresoController::class, 'store'])->middleware('permission:income.manage')->name('ingresos.store');
    Route::patch('/ingresos/{ingreso}/anular', [IngresoController::class, 'anular'])->middleware('permission:income.manage')->name('ingresos.anular');

    Route::get('/miembros', [MiembroController::class, 'index'])->middleware('permission:members.view')->name('miembros.index');
    Route::get('/miembros/create', [MiembroController::class, 'create'])->middleware('permission:members.manage')->name('miembros.create');
    Route::post('/miembros', [MiembroController::class, 'store'])->middleware('permission:members.manage')->name('miembros.store');
    Route::get('/miembros/{miembro}/edit', [MiembroController::class, 'edit'])->middleware('permission:members.manage')->name('miembros.edit');
    Route::put('/miembros/{miembro}', [MiembroController::class, 'update'])->middleware('permission:members.manage')->name('miembros.update');
    Route::delete('/miembros/{miembro}', [MiembroController::class, 'destroy'])->middleware('permission:members.manage')->name('miembros.destroy');

    Route::get('/egresos', [EgresoController::class, 'index'])->middleware('permission:expense.view')->name('egresos.index');
    Route::get('/egresos/create', [EgresoController::class, 'create'])->middleware('permission:expense.manage')->name('egresos.create');
    Route::post('/egresos', [EgresoController::class, 'store'])->middleware('permission:expense.manage')->name('egresos.store');
    Route::patch('/egresos/{egreso}/anular', [EgresoController::class, 'anular'])->middleware('permission:expense.manage')->name('egresos.anular');

    Route::get('/cuentas', [FinancialAccountController::class, 'index'])->middleware('permission:accounts.view')->name('cuentas.index');
    Route::get('/cuentas/create', [FinancialAccountController::class, 'create'])->middleware('permission:accounts.manage')->name('cuentas.create');
    Route::post('/cuentas', [FinancialAccountController::class, 'store'])->middleware('permission:accounts.manage')->name('cuentas.store');
    Route::get('/cuentas/{account}/edit', [FinancialAccountController::class, 'edit'])->middleware('permission:accounts.manage')->name('cuentas.edit');
    Route::put('/cuentas/{account}', [FinancialAccountController::class, 'update'])->middleware('permission:accounts.manage')->name('cuentas.update');
    Route::patch('/cuentas/{account}/estado', [FinancialAccountController::class, 'toggle'])->middleware('permission:accounts.manage')->name('cuentas.toggle');

    Route::get('/administracion/accesos', [UserAccessController::class, 'index'])->middleware('permission:users.manage')->name('accesos.index');
    Route::post('/administracion/accesos', [UserAccessController::class, 'store'])->middleware('permission:users.manage')->name('accesos.store');
    Route::put('/administracion/accesos/{user}', [UserAccessController::class, 'update'])->middleware('permission:users.manage')->name('accesos.update');
});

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


