<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [UsuarioController::class, 'index'])->name('login');
Route::post('/login', [UsuarioController::class, 'login'])->name('login.post');
Route::get('/logout', [UsuarioController::class, 'logout'])->name('logout');

Route::middleware(['verify.session'])->group(function () {
    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.web.index');
    Route::get('/productos/create', [ProductoController::class, 'create'])->name('productos.web.create');
    Route::get('/productos/{id}/edit', [ProductoController::class, 'edit'])->name('productos.web.edit');
    Route::get('/productos/{id}', [ProductoController::class, 'show'])->name('productos.web.show');
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->name('productos.web.destroy');
    Route::post('/productos', [ProductoController::class, 'store'])->name('productos.web.store');
    Route::put('/productos/{id}', [ProductoController::class, 'update'])->name('productos.web.update');
});