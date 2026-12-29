<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ChiefReportsController extends Controller
{
    public function create(): View
    {
        return view('chief.chief-reports');
    }
}
