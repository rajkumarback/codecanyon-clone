<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class FrontendController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function dashboard(): View
    {
        return view('dashboard');
    }
}
