<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the shopping cart page.
     */
    public function cart()
    {
        return view('cart');
    }
}
