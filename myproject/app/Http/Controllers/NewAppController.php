<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class NewAppController extends Controller
{
    public function create(): View
    {
        return view('lgu.new-application');
    }
}
