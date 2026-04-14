<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\backend\SkillController;

Route::middleware('auth')->group(function () {

    Route::get('/skills', [SkillController::class, 'index']);
    Route::post('/skills', [SkillController::class, 'store']);
    Route::put('/skills/{id}', [SkillController::class, 'update']);
    Route::delete('/skills/{id}', [SkillController::class, 'destroy']);

});