<?php

<<<<<<< HEAD
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('products.index');
    Route::get('/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/', [ProductController::class, 'store'])->name('products.store');
    Route::get('/{id}', [ProductController::class, 'show'])->name('products.show');
});
=======
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductoController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'Home']);
Route::get('/products/create', [ProductoController::class, 'allProducts'])->name('products.create');
>>>>>>> bc49528e9d5915282c7da24b1313f9c67990e63f
