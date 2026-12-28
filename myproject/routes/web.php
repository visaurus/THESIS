<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\EmailOtpController;
use App\Http\Controllers\Auth\SuperAdminController;
use App\Http\Controllers\Auth\SystemAdminController;
use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ProfileController;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit')
    ->middleware('throttle:5,1');
Route::get('/email-otp', [EmailOtpController::class, 'show'])->name('email-otp.challenge');
Route::post('/email-otp', [EmailOtpController::class, 'verify'])
    ->name('email-otp.verify')
    ->middleware('throttle:5,1');
Route::post('/email-otp/resend', [EmailOtpController::class, 'resend'])
    ->name('email-otp.resend')
    ->middleware('throttle:3,1');

// for superadmin

Route::middleware(['auth', 'role:super admin,super administrator'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/manage-accounts', [SuperAdminController::class, 'manageAccounts'])
            ->name('accounts.index');
        Route::post('/manage-accounts', [AccountController::class, 'store'])
            ->name('accounts.store');
        Route::put('/manage-accounts/{account}', [AccountController::class, 'update'])
            ->name('accounts.update');
        Route::patch('/manage-accounts/{account}/status', [AccountController::class, 'updateStatus'])
            ->name('accounts.status');
        Route::delete('/manage-accounts/{account}', [AccountController::class, 'destroy'])
            ->name('accounts.destroy');
    });

// for systemadmin

Route::middleware(['auth', 'role:system admin,system administrator'])
    ->prefix('systemadmin')
    ->name('systemadmin.')
    ->group(function () {
        Route::get('/dashboard', [SystemAdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/manage-accounts', [SystemAdminController::class, 'manageAccounts'])
            ->name('accounts.index');
        Route::post('/manage-accounts', [AccountController::class, 'store'])
            ->name('accounts.store');
        Route::put('/manage-accounts/{account}', [AccountController::class, 'update'])
            ->name('accounts.update');
        Route::patch('/manage-accounts/{account}/status', [AccountController::class, 'updateStatus'])
            ->name('accounts.status');
        Route::delete('/manage-accounts/{account}', [AccountController::class, 'destroy'])
            ->name('accounts.destroy');
    });

// for chief

Route::middleware(['auth', 'role:ldmed chief'])
    ->prefix('chief')
    ->name('chief.')
    ->group(function () {
        Route::view('/dashboard', 'chief.chief_dashboard')
            ->name('dashboard');
    });

// for employee 

Route::middleware(['auth', 'role:ldmed employee'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {
        Route::view('/dashboard', 'employee.employee_dashboard')
            ->name('dashboard');
    });

// for lgu

Route::middleware(['auth', 'role:lgu'])
    ->prefix('lgu')
    ->name('lgu.')
    ->group(function () {
        Route::view('/dashboard', 'lgu.lgu_dashboard')
            ->name('dashboard');
    });

// logging out

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

//profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
});