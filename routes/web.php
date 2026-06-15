<?php

use App\Http\Controllers\ProductWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::prefix('products')->controller(ProductWebController::class)->group(function (){

Route::get('/','index')->name('products.index');
Route::post('/','store')->name('products.store');
Route::get('/create','create')->name('products.create');
});