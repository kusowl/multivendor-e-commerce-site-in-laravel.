<?php

use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Middleware\CheckRoles;
use App\Roles;
use Illuminate\Support\Facades\Route;

//  Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

// Dashboard Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard')->name('dashboard');
    Route::get('/dashboard/customer', fn () => view('dashboards.customer'))->middleware(CheckRoles::class.':'.Roles::rolesToString(Roles::Customer, Roles::Admin))->name('dashboard.customer');
    Route::get('/dashboard/partner', fn () => view('dashboards.partner'))->middleware(CheckRoles::class.':'.Roles::rolesToString(Roles::DeliveryPartner, Roles::Admin))->name('dashboard.partner');
    Route::get('/dashboard/vendor', fn () => view('dashboards.vendor'))->middleware(CheckRoles::class.':'.Roles::rolesToString(Roles::Vendor, Roles::Admin))->name('dashboard.vendor');
    Route::get('/dashboard/admin', fn () => view('dashboards.admin'))->middleware(CheckRoles::class.':'.Roles::rolesToString(Roles::Admin))->name('dashboard.admin');
});
