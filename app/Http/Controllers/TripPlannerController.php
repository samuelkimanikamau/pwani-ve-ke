<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\View\View;

class TripPlannerController extends Controller
{
    public function index(): View
    {
        return view('trip-planner.index');
    }

    public function show(Trip $trip): View
    {
        $trip->increment('views_count');
        $trip->load('items');

        return view('trip-planner.show', compact('trip'));
    }
}
