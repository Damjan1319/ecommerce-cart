<?php

use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// API routes for products
// All endpoints are publicly available for viewing, but can be protected by middleware
Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('api.products.index');
    Route::get('/{id}', [ProductController::class, 'show'])->name('api.products.show');
});

// API routes for cart - require authentication via session (for SPA)
Route::prefix('cart')->middleware(['web', 'auth'])->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('api.cart.index');
    Route::post('/', [CartController::class, 'store'])->name('api.cart.store');
    Route::get('/{id}', [CartController::class, 'show'])->name('api.cart.show');
    Route::put('/{id}', [CartController::class, 'update'])->name('api.cart.update');
    Route::delete('/{id}', [CartController::class, 'destroy'])->name('api.cart.destroy');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('api.cart.checkout');
});
