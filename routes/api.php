<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\ProductoController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/', function () {
    return view('welcome');
});

// Cambiamos "Router" por "Route"
Route::get('/productos', [ProductoController::class, 'index']);


Route::get('/productos/{id}', [ProductoController::class, 'show']);

Route::post('/productos', [ProductoController::class, 'create']);

Route::put('/productos/{id}', [ProductoController::class, 'update']);

Route::post('/productos', [ProductoController::class, 'store']);

Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);
