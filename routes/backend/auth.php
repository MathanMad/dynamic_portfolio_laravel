<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\backend\AuthController;

// Public
Route::post('/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');

// Protected
Route::middleware('auth')->group(function () {

    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/update-pin', [AuthController::class, 'updatePin']);

});