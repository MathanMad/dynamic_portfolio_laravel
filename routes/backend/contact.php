<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\backend\ContactController;

// Public
Route::post('/contact', [ContactController::class, 'store']);

// Admin
Route::middleware('auth')->group(function () {
    Route::get('/contacts', [ContactController::class, 'index']);
    Route::delete('/contacts/{id}', [ContactController::class, 'destroy']);
});