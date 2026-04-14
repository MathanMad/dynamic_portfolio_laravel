<?php

use Illuminate\Support\Facades\Route;

// include backend routes
Route::prefix('backend')->group(function () {
    require __DIR__.'/backend/auth.php';
    require __DIR__.'/backend/skills.php';
    require __DIR__.'/backend/experience.php';
    require __DIR__.'/backend/projects.php';
    require __DIR__.'/backend/contact.php';
});