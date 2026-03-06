<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Article;
use App\Models\Attraction;
use App\Models\Business;
use App\Models\County;
use App\Models\Event;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        $counties = County::withCount(['attractions', 'accommodations', 'events', 'businesses'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $stats = [
            'attractions' => Attraction::where('status', 'published')->count(),
            'accommodations' => Accommodation::where('status', 'published')->count(),
            'events' => Event::where('status', 'published')->count(),
            'businesses' => Business::where('status', 'published')->count(),
            'articles' => Article::where('status', 'published')->count(),
            'counties' => $counties->count(),
        ];

        return view('pages.about', compact('counties', 'stats'));
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
}
