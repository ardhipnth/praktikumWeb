<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\AuthController;

// PUBLIC ROUTES
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::get('/media', [MediaController::class, 'index']);
Route::get('/media/{media}', [MediaController::class, 'show']);

// PROTECTED ROUTES
Route::middleware('auth:api')->group(function () {

    // Authentication
    Route::prefix('auth')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    // User collection
    Route::get('/users/{user}', [UserController::class, 'show']);
    Route::get('/users/{user}/collection', [UserController::class, 'collection']);

    Route::post(
        '/users/{user}/collection/{media}',
        [UserController::class, 'attach']
    );

    Route::delete(
        '/users/{user}/collection/{media}',
        [UserController::class, 'detach']
    );

    // CREATOR STUDIO
    Route::prefix('creator-studio')
        ->middleware('role:creator')
        ->group(function () {
            Route::apiResource('media', MediaController::class)
                ->parameters(['media' => 'media']);
        });
});
