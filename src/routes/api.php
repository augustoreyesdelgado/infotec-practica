<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

Route::get('/productos', [ProductoController::class, 'index']);

Route::post('/productos/sumar', [ProductoController::class, 'sumar']);

Route::post('/productos/agregar-impuesto', [ProductoController::class, 'agregarImpuesto']);