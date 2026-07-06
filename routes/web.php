<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GoogleController;



Route::get('/', [HomeController::class, 'index'])->name('home');

// Login
Route::get('/login', [HomeController::class, 'loginPage'])->name('login');
Route::post('/login', [HomeController::class, 'login'])->name('login.store');

// Register
Route::get('/signup', [HomeController::class, 'signup'])->name('signup');
Route::post('/register', [HomeController::class, 'register'])->name('register.store');

// Logout
Route::post('/logout', [HomeController::class, 'logout'])->name('logout');

// Admin Dashboard
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');



Route::get('/otp-form', function () {
    return view('otp');
})->name('otp.form');

Route::post('/otp-verify', [HomeController::class, 'verifyOtp'])->name('otp.verify');




Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);