<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('landing');
})->name('landing');

// Catálogo público dinámico
Route::get('/catalogo', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalogo/{product}', [CatalogController::class, 'show'])->name('catalog.show');

// Autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('mis-productos', ProductController::class)
        ->parameters(['mis-productos' => 'product'])
        ->names('products');

    // Carrito
    Route::get('/mi-carrito', [CartController::class, 'index'])->name('cart.index');
    Route::post('/mi-carrito/agregar', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/mi-carrito/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/mi-carrito/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::delete('/mi-carrito', [CartController::class, 'clear'])->name('cart.clear');

    // Compras y ventas
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout.store');

    Route::get('/mis-compras', [OrderController::class, 'purchases'])->name('orders.purchases');
    Route::get('/mis-compras/{order}', [OrderController::class, 'showPurchase'])->name('orders.show');

    Route::get('/mis-ventas', [OrderController::class, 'sales'])->name('sales.index');
    Route::get('/mis-ventas/{order}', [OrderController::class, 'showSale'])->name('sales.show');

    // Perfil
    Route::get('/mi-perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/mi-perfil', [ProfileController::class, 'update'])->name('profile.update');
    // Administración
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
}
);