<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SuperAdminController extends Controller
{
    public function dashboard(): View
    {
        return view('superadmin.superadmin_dashboard');
    }

    public function manageAccounts(): View
    {
        return view('superadmin.superadmin_manage_accounts');
    }
}
