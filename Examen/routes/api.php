<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [App\Http\Controllers\LoginController::class, 'login']);
//midedleware para proteger las rutas de la api y permitir solo a usuarios autenticados
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [App\Http\Controllers\LoginController::class, 'logout']);
    Route::get('/me', [App\Http\Controllers\LoginController::class, 'me']);
});

