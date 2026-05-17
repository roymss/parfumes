<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Journal;

class JournalController extends Controller
{
    /**
     * Display the olfactory journal listing.
     */
    public function index()
    {
        // Fetch all journals from database
        $journals = Journal::all();
        
        // For demonstration, let's take the first one as featured and the rest as grid.
        $featuredPost = $journals->first();
        $gridPosts = $journals->skip(1)->values();

        return view('journal', compact('featuredPost', 'gridPosts'));
    }
}
