<?php

use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('users')->controller(ProductController::class)
    ->group(function () {
        Route::get('/', 'index');
        Route::get('/{products}', 'create');
        Route::post('/', 'store');
       // Route::put('/{product}', 'update');
       // Route::delete('/{product}', 'destroy');
    });