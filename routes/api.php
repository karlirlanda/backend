<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::post('/register', [RegisteredUserController::class, 'store']);

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware(['auth:sanctum'])->group(function () {


    Route::get('/user', [AuthenticatedSessionController::class, 'user']);

    Route::get('/images', [ImageController::class, 'index']);
    Route::post('/image', [ImageController::class, 'store']);
    Route::delete('/images/{image}', [ImageController::class, 'destroy']);


    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);
    });
});



