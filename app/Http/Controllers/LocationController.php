<?php

namespace App\Http\Controllers;

use App\Models\Location;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::orderByDesc('is_main')->orderBy('name')->get();

        return view('locations.index', compact('locations'));
    }
}
