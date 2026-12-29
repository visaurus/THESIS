<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\EmailOtpController;
use App\Http\Controllers\Auth\PasswordRecoveryController;
use App\Http\Controllers\Auth\SuperAdminController;
use App\Http\Controllers\Auth\SystemAdminController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\PasswordResetRequestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\NewAppController;
use App\Http\Controllers\AppHistoryController;
use App\Http\Controllers\ChiefRecordsController;
use App\Http\Controllers\EmployeeRecordsController;
use App\Http\Controllers\EmployeeReportsController;
use App\Http\Controllers\ChiefReportsController;




Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit')
    ->middleware('throttle:5,1');
Route::get('/forgot-password', [PasswordRecoveryController::class, 'showRequestForm'])
    ->name('password.request');
Route::post('/forgot-password', [PasswordRecoveryController::class, 'start'])
    ->name('password.email')
    ->middleware('throttle:5,1');
Route::get('/password/request/{token}', [PasswordRecoveryController::class, 'showRequestDetails'])
    ->name('password.request.details');
Route::post('/password/request/{token}', [PasswordRecoveryController::class, 'submitRequestDetails'])
    ->name('password.request.submit')
    ->middleware('throttle:5,1');
Route::get('/password-recovery/otp', [PasswordRecoveryController::class, 'showOtpForm'])
    ->name('password.otp.show');
Route::post('/password-recovery/otp', [PasswordRecoveryController::class, 'verifyOtpAndReset'])
    ->name('password.otp.verify')
    ->middleware('throttle:5,1');
Route::get('/password/reset/{token}', [PasswordRecoveryController::class, 'showResetForm'])
    ->name('password.reset');
Route::post('/password/reset', [PasswordRecoveryController::class, 'resetPassword'])
    ->name('password.update')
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

        Route::get('/password-requests', [PasswordResetRequestController::class, 'index'])
            ->name('password-requests.index');
        Route::get('/password-requests/{requestId}/government-id', [PasswordResetRequestController::class, 'downloadGovernmentId'])
            ->name('password-requests.id');
        Route::post('/password-requests/{requestId}/approve', [PasswordResetRequestController::class, 'approve'])
            ->name('password-requests.approve');
        Route::post('/password-requests/{requestId}/reject', [PasswordResetRequestController::class, 'reject'])
            ->name('password-requests.reject');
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

        Route::get('/password-requests', [PasswordResetRequestController::class, 'index'])
            ->name('password-requests.index');
        Route::get('/password-requests/{requestId}/government-id', [PasswordResetRequestController::class, 'downloadGovernmentId'])
            ->name('password-requests.id');
        Route::post('/password-requests/{requestId}/approve', [PasswordResetRequestController::class, 'approve'])
            ->name('password-requests.approve');
        Route::post('/password-requests/{requestId}/reject', [PasswordResetRequestController::class, 'reject'])
            ->name('password-requests.reject');
    });

// for chief

Route::middleware(['auth', 'role:ldmed chief'])
    ->prefix('chief')
    ->name('chief.')
    ->group(function () {
        Route::view('/dashboard', 'chief.chief_dashboard')
            ->name('dashboard');

        Route::get('/records-manage', [ChiefRecordsController::class, 'create'])
            ->name('records-manage');

        Route::get('/chief-reports', [ChiefReportsController::class, 'create'])
            ->name('chief-reports');
    });

// for employee 

Route::middleware(['auth', 'role:ldmed employee'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {
        Route::view('/dashboard', 'employee.employee_dashboard')
            ->name('dashboard');

        Route::get('/employee-records-manage', [EmployeeRecordsController::class, 'create'])
            ->name('employee-records-manage');

        Route::get('/employee-reports', [EmployeeReportsController::class, 'create'])
            ->name('employee-reports');
    });

// for lgu

Route::middleware(['auth', 'role:lgu'])
    ->prefix('lgu')
    ->name('lgu.')
    ->group(function () {
        Route::view('/dashboard', 'lgu.lgu_dashboard')
            ->name('dashboard');

        Route::get('/new-application', [NewAppController::class, 'create'])
            ->name('new-application');

        Route::view('/req_guide', 'lgu.req_guide')
            ->name('req_guide');

        Route::get('/app_history', [AppHistoryController::class, 'viewHistory'])
            ->name('app_history');

    });

// logging out

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

//profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
});