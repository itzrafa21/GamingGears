<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
<<<<<<< HEAD
use App\Http\Controllers\DashboardController;
=======
>>>>>>> c0eadfd063991834d2f455ed4decec38c93b4b19

Route::get('/', function () {
    return view('welcome');
});

<<<<<<< HEAD

=======
// Authentication Routes
>>>>>>> c0eadfd063991834d2f455ed4decec38c93b4b19
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

<<<<<<< HEAD
Route::get('/profile', function () {
    return view('profile');
});



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

Route::get('/Categories/keyboard', function () {
    return view('categories.keyboard');
});

Route::get('/Categories/mouse', function () {
    return view('categories.mouse');
});

Route::get('/Categories/monitor', function () {
    return view('categories.monitor');
});

Route::get('/Categories/mousepad', function () {
    return view('categories.mousepad');
});

Route::get('/Categories/headset', function () {
    return view('categories.headset');
});

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');
=======
// Dashboard Route
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');
>>>>>>> c0eadfd063991834d2f455ed4decec38c93b4b19
