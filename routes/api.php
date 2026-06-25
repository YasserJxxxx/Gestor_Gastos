<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\TransaccionController;
use App\Http\Controllers\CategoriaController;

// Ruta de prueba Health Check
Route::get('/ping', [HealthController::class, 'ping']);
Route::apiResource('transacciones', TransaccionController::class);
Route::apiResource('categorias', CategoriaController::class);