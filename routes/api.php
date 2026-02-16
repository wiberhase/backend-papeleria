<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CotizacionController;
// --- RUTAS PÚBLICAS ---

// Login
Route::post('/login', [AuthController::class, 'login']);
Route::post('/productos/update/{id}', [ProductController::class, 'update']);
// Productos (CRUD Completo)
Route::get('/productos', [ProductController::class, 'index']);       // Ver lista
Route::post('/productos', [ProductController::class, 'store']);      // Crear nuevo
Route::put('/productos/{id}', [ProductController::class, 'update']); // Editar
Route::delete('/productos/{id}', [ProductController::class, 'destroy']); // Borrar
Route::post('/productos/{id}/click', [App\Http\Controllers\ProductController::class, 'registerClick']);
Route::post('/cotizaciones', [CotizacionController::class, 'store']);

// --- RUTAS PROTEGIDAS (Requieren Token) ---
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    Route::post('/logout', [AuthController::class, 'logout']);
});