<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class EmployeeRecordsController extends Controller
{
    public function create(): View
    {
        return view('employee.employee-records-manage');
    }
}
