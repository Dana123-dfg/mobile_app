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
Route::put('/foods/{id}', [FoodController::class, 'update']);
Route::delete('/foods/{id}', [FoodController::class, 'destroy']);

Route::post('/drinks', [DrinkController::class, 'store']);
Route::get('/drinks', [DrinkController::class, 'index']);
Route::put('/drinks/{id}', [DrinkController::class, 'update']);
Route::delete('/drinks/{id}', [DrinkController::class, 'destroy']);

Route::post('/snacks', [SnackController::class, 'store']);
Route::get('/snacks', [SnackController::class, 'index']);
Route::put('/snacks/{id}', [SnackController::class, 'update']);
Route::delete('/snacks/{id}', [SnackController::class, 'destroy']);

Route::post('/desserts', [DessertController::class, 'store']);
Route::get('/desserts', [DessertController::class, 'index']);
Route::put('/desserts/{id}', [DessertController::class, 'update']);
Route::delete('/desserts/{id}', [DessertController::class, 'destroy']);

Route::post('/popularfoods', [PopularFoodController::class, 'store']);
Route::get('/popularfoods', [PopularFoodController::class, 'index']);
Route::put('/popularfoods/{id}', [PopularFoodController::class, 'update']);
Route::delete('/popularfoods/{id}', [PopularFoodController::class, 'destroy']);

Route::post('/_all_foods', [AllFoodController::class, 'store']);
Route::get('/_all_foods', [AllFoodController::class, 'index']);
Route::put('/_all_foods/{id}', [AllFoodController::class, 'update']);
Route::delete('/_all_foods/{id}', [AllFoodController::class, 'destroy']);