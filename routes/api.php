<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\DrinkController;
use App\Http\Controllers\SnackController;
use App\Http\Controllers\DessertController;
use App\Http\Controllers\PopularFoodController;
use App\Http\Controllers\AllFoodController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/foods', [FoodController::class, 'store']);
Route::get('/foods', [FoodController::class, 'index']);

Route::post('/drinks', [DrinkController::class, 'store']);
Route::get('/drinks', [DrinkController::class, 'index']);

Route::post('/snacks', [SnackController::class, 'store']);
Route::get('/snacks', [SnackController::class, 'index']);

Route::post('/desserts', [DessertController::class, 'store']);
Route::get('/desserts', [DessertController::class, 'index']);

Route::post('/popularfoods', [PopularFoodController::class, 'store']);
Route::get('/popularfoods', [PopularFoodController::class, 'index']);

Route::post('/_all_foods', [AllFoodController::class, 'store']);
Route::get('/_all_foods', [AllFoodController::class, 'index']);