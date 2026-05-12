<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\OrderController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/hello', [UserController::class, 'hello']);

Route::post('/greet', [UserController::class, 'greet']);

// Route::get('/foods', [FoodController::class, 'index']);
// Route::get('/foods/{id}', [FoodController::class, 'show']);
// Route::post('/foods', [FoodController::class, 'store']);
// Route::put('/foods/{id}', [FoodController::class, 'update']);
// Route::delete('/foods/{id}', [FoodController::class, 'destroy']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout', [AuthController::class, 'logout']);

    // Route::get('/orders', [OrderController::class, 'index']);

    Route::apiResource('orders', OrderController::class);
    
    Route::post('/stock', [StockController::class, 'store']);
    Route::get('/foods/filter', [FoodController::class, 'filter']);
    Route::apiResource('foods', FoodController::class);
});