<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Public view for unregistered users
Route::get('/', function () {
    return view('landingpage');
})->name('landingpage');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected view for registered users only (Guest users cannot access this)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');
