<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController; // <--- Importante que esto esté aquí
use Illuminate\Support\Facades\Schedule;

// Ruta pública
Route::get('/productos', [ProductController::class, 'index']);

// Ruta de usuario (por defecto)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Agrega esta línea:
// Esto le dice a Laravel: "Cada hora, revisa los modelos prunable y bórralos"
Schedule::command('model:prune')->hourly();