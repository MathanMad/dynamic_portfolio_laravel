<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\backend\ExperienceController;

Route::middleware('auth')->group(function () {

    Route::get('/experiences', [ExperienceController::class, 'index']);
    Route::post('/experiences', [ExperienceController::class, 'store']);
    Route::put('/experiences/{id}', [ExperienceController::class, 'update']);
    Route::delete('/experiences/{id}', [ExperienceController::class, 'destroy']);

});