<?php
use App\Http\Controllers\{AuthController, GoogleController, PesananController};
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/pesanan');
Route::get('/pesanan', [PesananController::class, 'index']);
Route::view('/info', 'info')->name('info');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback']);
});

Route::middleware('auth')->group(function () {
    Route::post('/pesanan', [PesananController::class, 'store']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});