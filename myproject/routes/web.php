<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SuperAdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

// for superadmin

Route::middleware('auth')->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/manage-accounts', [SuperAdminController::class, 'manageAccounts'])
        ->name('accounts.index');
});
