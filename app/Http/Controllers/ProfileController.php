<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Display private client dashboard
     */
    public function show()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        return view('profile');
    }
}
