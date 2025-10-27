<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PayPalController;

// 🔹 Página principal
Route::get('/', [HomeController::class, 'index'])->name('home');

// 🔹 Autenticación (solo invitados)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.post');
});

// 🔹 Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// 🔹 Dashboard de admin
Route::middleware('auth')->get('/admin/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');

// 🔹 Productos
Route::prefix('productos')->group(function () {
    Route::get('/', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('/tipo/{tipo}', [ProductoController::class, 'filtrarPorTipo'])->name('productos.tipo');
    Route::get('/{id}', [ProductoController::class, 'show'])->where('id', '[0-9]+')->name('productos.show');
    Route::get('/buscar-productos', [ProductoController::class, 'buscar'])->name('productos.buscar');
});


// 🔹 Carrito (solo autenticados)
Route::middleware('auth')->group(function () {
    Route::post('/carrito/agregar/{producto}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::get('/carrito', [CarritoController::class, 'mostrar'])->name('carrito.mostrar');
    Route::delete('/carrito/eliminar/{id}', [CarritoController::class, 'eliminarItem'])->name('carrito.eliminar');
    Route::post('/carrito/comprar', [CarritoController::class, 'comprar'])->name('carrito.comprar');
    Route::middleware('auth')->get('/compras', [CarritoController::class, 'historial'])->name('compras.historial');


});

// 🔹 PayPal (solo autenticados)
Route::middleware('auth')->group(function () {
    Route::get('/paypal/pagar', [PayPalController::class, 'pagar'])->name('paypal.pagar');
    Route::get('/paypal/exito', [PayPalController::class, 'exito'])->name('paypal.exito');
    Route::get('/paypal/cancelar', [PayPalController::class, 'cancelar'])->name('paypal.cancelar');
});
