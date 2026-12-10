<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [App\Http\Controllers\LoginController::class, 'login']);
//midedleware para proteger las rutas de la api y permitir solo a usuarios autenticados

//Probar rutas sin proteccion de autenticacion


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [App\Http\Controllers\LoginController::class, 'logout']);
    Route::get('/me', [App\Http\Controllers\LoginController::class, 'me']);
    Route::get('/productos', [App\Http\Controllers\ProductoController::class, 'index']);
    Route::post('/productos', [App\Http\Controllers\ProductoController::class, 'store']);
    Route::put('/productos/{id}', [App\Http\Controllers\ProductoController::class, 'update']);
    Route::delete('/productos/{id}', [App\Http\Controllers\ProductoController::class, 'destroy']);
    Route::get('/productos/{id}', [App\Http\Controllers\ProductoController::class, 'show']);
});

