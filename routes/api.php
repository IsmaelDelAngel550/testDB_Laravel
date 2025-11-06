<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Product;

Route::get('/hello', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('products', 'App\Http\Controllers\ProductController');
// Route::apiResource('categories', 'App\Http\Controllers\CategoryController');
// Route::apiResource('users', 'App\Http\Controllers\UserController');
Route::get('products/holabro', [Product::class, 'holabro']);