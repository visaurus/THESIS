<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AccountController as ManageAccountsController;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuperAdminController extends Controller
{
    public function dashboard(): View
    {
        return view('superadmin.superadmin_dashboard');
    }

    public function manageAccounts(Request $request, ManageAccountsController $accounts): View
    {
        return $accounts->index($request);
    }
}
