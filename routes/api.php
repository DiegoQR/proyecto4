<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::resource('productos', App\Http\Controllers\WSProductoController::class);
