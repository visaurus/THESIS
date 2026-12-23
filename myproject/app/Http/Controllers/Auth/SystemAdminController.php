<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SystemAdminController extends Controller
{
    public function dashboard(): View
    {
        return view('systemadmin.systemadmin_dashboard');
    }

    public function manageAccounts(): View
    {
        return view('systemadmin.systemadmin_manage_accounts');
    }
}
