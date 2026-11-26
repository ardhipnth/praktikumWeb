<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\UserController;

// CRUD Media
Route::apiResource('media', MediaController::class)
    ->parameters(['media' => 'media']);

// Detail pengguna
Route::get('/users/{user}', [
    UserController::class,
    'show'
]);

// Menampilkan koleksi pengguna
Route::get('/users/{user}/collection', [
    UserController::class,
    'collection'
]);

// Custom action: attach media
Route::post('/users/{user}/collection/{media}', [
    UserController::class,
    'attach'
]);

// Custom action: detach media
Route::delete('/users/{user}/collection/{media}', [
    UserController::class,
    'detach'
]);
