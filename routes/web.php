<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GoogleController;


// show 
Route::get('/', [HomeController::class, 'index'])->name('home');

// Login
Route::get('/login', [HomeController::class, 'loginPage'])->name('login');
Route::post('/login', [HomeController::class, 'login'])->name('login.store');

// Register
Route::get('/signup', [HomeController::class, 'signup'])->name('signup');
Route::post('/register', [HomeController::class, 'register'])->name('register.store');

// Logout
Route::get('/logout', [HomeController::class, 'logout'])->name('logout');

// Admin Dashboard
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');


Route::get('/otp-form', function () {return view('otp');})->name('otp.form');

Route::post('/otp-verify', [HomeController::class, 'verifyRegisterOtp'])
    ->name('verifyRegisterOtp');



Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

// forget paasword
Route::get('/forget-password', [HomeController::class, 'forgetPassword']);


Route::post('/forget-password', [HomeController::class, 'sendResetLink'])->name('forget.password.post');
Route::get('/verify-otp', [HomeController::class, 'showOtpForm'])->name('otp.form');
Route::post('/verify-otp', [HomeController::class, 'verifyOtp'])->name('verify.otp');

// Route::get('/otp-enter', [HomeController::class, 'showOtpForm'])->name('otp-enter');
Route::post('/verify-register-otp', [HomeController::class, 'verifyRegisterOtp']);

Route::get('/password-reset', [HomeController::class, 'showPasswordResetPage'])->name('password-reset-page');
Route::post('/password-reset', [HomeController::class, 'updatePassword'])->name('password-reset');