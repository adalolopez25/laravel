<?php

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductoController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'Home']);
Route::get('/products/create', [ProductoController::class, 'allProducts'])->name('products.create');
