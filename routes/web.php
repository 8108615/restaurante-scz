<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Grupo Administrativo (/admin/...)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('usuarios', UserController::class)
            ->parameters(['usuarios' => 'user'])
            ->middleware('permission:usuarios.ver');

        Route::resource('roles', RoleController::class)
            ->middleware('permission:roles.ver');

        Route::resource('categorias', CategoriaController::class)
            ->middleware('permission:productos.ver');

        Route::resource('productos', ProductoController::class)
            ->middleware('permission:productos.ver');
    });
});

require __DIR__.'/auth.php';
