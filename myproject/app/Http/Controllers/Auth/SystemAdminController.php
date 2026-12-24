<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AccountController as ManageAccountsController;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SystemAdminController extends Controller
{
    public function dashboard(): View
    {
        return view('systemadmin.systemadmin_dashboard');
    }

    public function manageAccounts(Request $request, ManageAccountsController $accounts): View
    {
        return $accounts->index($request);
    }
}
