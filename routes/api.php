<?php

use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

// API routes for AJAX calls (used in POS)
Route::get('/products/search', [ProductApiController::class, 'search'])->name('api.products.search');
Route::get('/products/{product}', [ProductApiController::class, 'show'])->name('api.products.show');

