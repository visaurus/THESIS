<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*Route::post('/superadmin/superadmin_dashboard', function (Request $request) {
    return view('login');
});*/

Route::get('/', function () {
    return view('login');
});


