<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

Route::get('/superadmin/superadmin_dashboard', function () {
    return view('superadmin.superadmin_dashboard');
})->name('superadmin.dashboard');

