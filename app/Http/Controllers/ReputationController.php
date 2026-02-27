<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ReputationController extends Controller
{
    public function index(): View
    {
        return view('user.reputation');
    }
}
