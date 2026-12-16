<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::available()->orderByDesc('badge')->limit(4)->get();
        $mainLocation = Location::where('is_main', true)->first() ?? Location::first();

        return view('home', compact('featured', 'mainLocation'));
    }
}
