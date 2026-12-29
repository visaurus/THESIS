<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ChiefRecordsController extends Controller
{
    public function create(): View
    {
        return view('chief.records-manage');
    }
}
