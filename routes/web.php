<?php

use App\Http\Controllers\AnalyticController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Storefront & Products
Route::get('/', [ProductController::class, 'home'])->name('home');
Route::get('/productos', [ProductController::class, 'index'])->name('products.index');
Route::get('/productos/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// Auth (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/registro', [UserController::class, 'showRegister'])->name('register');
    Route::post('/registro', [UserController::class, 'register'])->name('register.store');
    Route::get('/login', [UserController::class, 'showLogin'])->name('login');
    Route::post('/login', [UserController::class, 'login'])->name('login.attempt');
});

// Authenticated User, Cart & Orders
Route::middleware('auth')->group(function () {
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');

    // Profile & Account deletion
    Route::get('/perfil', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/perfil', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/perfil', [UserController::class, 'destroyAccount'])->name('profile.destroy');

    // Cart
    Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
    Route::post('/carrito/anadir/{product:slug}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/carrito/item/{item}', [CartController::class, 'updateItem'])->name('cart.update');
    Route::delete('/carrito/item/{item}', [CartController::class, 'removeItem'])->name('cart.remove');

    // Checkout & Orders
    Route::get('/checkout', [OrderController::class, 'showCheckout'])->name('checkout.show');
    Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
    Route::get('/pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pedidos/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// Client-side Analytics Telemetry Beacon
Route::post('/analytics/track', [AnalyticController::class, 'track'])->name('analytics.track');

// Demo route to test automatic Exception model logging
Route::get('/demo/test-exception', [AnalyticController::class, 'simulateException'])->name('demo.exception');
