<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\BookingController;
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

//! Categories
Route::group([['middleware' => 'auth:sanctum', 'is_admin']], function () {
    Route::apiResource('/categories', CategoryController::class)->except('update');
    Route::post('/categories/{category}', [CategoryController::class, 'update']);
    Route::post('/bookings/{booking}', [BookingController::class, 'update']);
    Route::apiResource('/events', EventController::class)->except('update');
    Route::post('/events/{event}', [EventController::class, 'update']);
});

Route::apiResource('/bookings', BookingController::class)->except('update')->
middleware('auth:sanctum');



// Route::get('/categories', [CategoryControlerr::class, 'index']);
// Route::get('/categories/{category:id}', [CategoryControlerr::class, 'show']);
// Route::get('/categories/{id}', [CategoryControlerr::class, 'show']);