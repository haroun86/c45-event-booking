<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::post('/register',[AuthController::class, 'register']);
// Route::post('/login',[AuthController::class, 'login']);
// Route::post('/logout',[AuthController::class, 'logout'])
// ->middleware('auth:sanctum');
// Route::post('/logout',[AuthController::class, 'logout'])
// ->middleware('auth:sanctum');
// Route::post('/profile',[AuthController::class, 'profile'])
// ->middleware('auth:sanctum');

// مسارات متاحة للجميع (Public Routes)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// مسارات محمية (Protected Routes) - تحتاج Token للوصول إليها
Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
});