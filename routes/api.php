<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\CarritoController;

// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::put('/password', [AuthController::class, 'updatePassword']);

    // Carrito
    Route::get('/carrito', [CarritoController::class, 'show']);
    Route::post('/carrito/items', [CarritoController::class, 'addItem']);
    Route::put('/carrito/items/{item}', [CarritoController::class, 'updateItem']);
    Route::delete('/carrito/items/{item}', [CarritoController::class, 'removeItem']);
    Route::delete('/carrito', [CarritoController::class, 'clear']);

    // Pedidos (solo usuarios autenticados)
    Route::apiResource('pedidos', PedidoController::class);
});

// Rutas públicas para productos y categorías
Route::apiResource('productos', ProductoController::class)->only(['index', 'show']);
Route::apiResource('categorias', CategoriaController::class)->only(['index', 'show']);

// Rutas protegidas para administración de productos y categorías
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::apiResource('productos', ProductoController::class)->except(['index', 'show']);
    Route::apiResource('categorias', CategoriaController::class)->except(['index', 'show']);
});
