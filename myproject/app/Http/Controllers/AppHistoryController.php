<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AppHistoryController extends Controller
{
        public function viewHistory(): View
    {
        return view('lgu.app_history');
    }
}
