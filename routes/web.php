<?php

use App\Http\Controllers\Web\ProductWebController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductWebController::class, 'index']);
Route::get('/products', [ProductWebController::class, 'index'])->name('products.index');

// API Routes
Route::prefix('api')->group(function () {
    Route::get('/products/categories', [ProductController::class, 'categories']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);
});