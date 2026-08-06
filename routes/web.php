<?php

use App\Http\Controllers\Auth\Login;
use App\Http\Controllers\Auth\Logout;
use App\Http\Controllers\Auth\Register;
use App\Http\Controllers\BemTeViController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BemTeViController::class, 'index']);
Route::middleware('auth')->group(function () {
    Route::post('/assovios', [BemTeViController::class, 'store']);
    Route::get('/assovios/{assovio}/edit', [BemTeViController::class, 'edit']);
    Route::put('/assovios/{assovio}', [BemTeViController::class, 'update']);
    Route::delete('/assovios/{assovio}', [BemTeViController::class, 'destroy']);
});

// Register Routes
Route::view('/register', 'auth.register')
    ->middleware('guest') // Only someone not authed can acess
    ->name('register');
Route::post('/register', Register::class)
    ->middleware('guest'); // Only someone not authed can acess
Route::post('/logout', Logout::class)
    ->middleware('auth'); // Only someone authed can acess

// Login routes
Route::view('/login', 'auth.login')
    ->middleware('guest')
    ->name('login');

Route::post('/login', Login::class)
    ->middleware('guest');

// Logout route
Route::post('/logout', Logout::class)
    ->middleware('auth')
    ->name('logout');
