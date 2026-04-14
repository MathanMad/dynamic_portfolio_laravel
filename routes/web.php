<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// login page
Route::get('/admin/login', function () {
    return view('backend.auth.login');
})->name('login');

// handle login
Route::post('/admin/login', [App\Http\Controllers\backend\AuthController::class, 'login'])->name('login.post');

// protected routes
Route::middleware('auth')->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('backend.dashboard');
    });

});