<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;

// Rute ini akan memiliki awalan URL /admin
Route::prefix('admin')->name('admin.')->group(function () {

    // Menampilkan form login admin
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
                ->middleware('guest')
                ->name('login');

    // Memproses login
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
                ->middleware('guest');

    // Memproses logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
                ->middleware('auth')
                ->name('logout');
});