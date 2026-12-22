<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::post("/superadmin/superadmin_dashboard", function (Request $request) {

    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $email = $request->input("email");
    $password = $request->input("password");

    return view('superadmin/superadmin_dashboard');
})->name('superadmin/superadmin_dashboard');

Route::get('/', function () {
    return view('login');
});


