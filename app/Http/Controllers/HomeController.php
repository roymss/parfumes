<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Journal;

class HomeController extends Controller
{
    /**
     * Display the application homepage.
     */
    public function index()
    {
        $featuredProducts = Product::take(3)->get();
        $journalPosts = Journal::take(2)->get();

        return view('home', compact('featuredProducts', 'journalPosts'));
    }
}
