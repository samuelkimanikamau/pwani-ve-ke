<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Article;
use App\Models\Attraction;
use App\Models\Business;
use App\Models\County;
use App\Models\Event;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $counties = County::where('is_active', true)->get();

        $featuredAttractions = Attraction::where('status', 'published')
            ->where('is_featured', true)
            ->with(['county', 'category'])
            ->latest()
            ->take(6)
            ->get();

        $featuredAccommodations = Accommodation::where('status', 'published')
            ->where('is_featured', true)
            ->with(['county', 'category'])
            ->latest()
            ->take(4)
            ->get();

        $upcomingEvents = Event::where('status', 'published')
            ->where('starts_at', '>', now())
            ->with(['county', 'category'])
            ->orderBy('starts_at')
            ->take(4)
            ->get();

        $latestArticles = Article::where('status', 'published')
            ->with(['county', 'category', 'author'])
            ->latest('published_at')
            ->take(4)
            ->get();

        $featuredBusinesses = Business::where('status', 'published')
            ->where('is_featured', true)
            ->with(['county', 'category'])
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact(
            'counties',
            'featuredAttractions',
            'featuredAccommodations',
            'upcomingEvents',
            'latestArticles',
            'featuredBusinesses',
        ));
    }
}
