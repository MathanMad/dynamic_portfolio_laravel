<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\backend\ProjectController;

Route::middleware('auth')->group(function () {

    Route::get('/projects', [ProjectController::class, 'index']);
    Route::post('/projects', [ProjectController::class, 'store']);
    Route::put('/projects/{id}', [ProjectController::class, 'update']);
    Route::delete('/projects/{id}', [ProjectController::class, 'destroy']);

});