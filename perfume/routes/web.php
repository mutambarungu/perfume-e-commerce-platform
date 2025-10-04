<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

// Authentication routes
Auth::routes();

// Home / Dashboard route (protected)
Route::get('/home', [HomeController::class, 'index'])
    ->name('home')
    ->middleware('auth');

// Optional: redirect root "/" to home
Route::get('/', function () {
    return redirect()->route('home');
});

// Group routes that require authentication
Route::middleware('auth')->group(function () {
    // Product management (add, edit, delete)
    Route::resource('products', ProductController::class);

    // Cart routes
    Route::resource('cart', CartController::class);

    // Order routes
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
});
