<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class EmployeeReportsController extends Controller
{
    public function create(): View
    {
        return view('employee.employee-reports');
    }
}
