<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// DUMMY: nanti diganti ProductCatalogController di M4
Route::get('/', function () {
    return view('welcome');
})->name('shop.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// DUMMY: nanti diganti route admin lengkap di M7 / M8.1
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', fn () => 'Dashboard admin sementara')->name('dashboard');
});