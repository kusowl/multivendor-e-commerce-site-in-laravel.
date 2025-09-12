<?php

use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Middleware\RedirectBasedOnUserRole;
use Illuminate\Support\Facades\Route;

//  Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

// Dashboard Routes
Route::get('/dashboard')->name('dashboard')->middleware(RedirectBasedOnUserRole::class);
Route::middleware('auth')->group(function () {
    Route::get('/dashboard/vendor', fn () => view('dashboards.vendor'))->name('dashboard.vendor');
    Route::get('/dashboard/customer', fn () => view('dashboards.customer'))->name('dashboard.customer');
    Route::get('/dashboard/admin', fn () => view('dashboards.admin'))->name('dashboard.admin');
    Route::get('/dashboard/partner', fn () => view('dashboards.partner'))->name('dashboard.partner');
});
