<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Article;
use App\Models\Attraction;
use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->input('q', '');
        $results = collect();

        if (strlen($query) >= 2) {
            $attractions = Attraction::where('status', 'published')
                ->where(fn ($q) => $q->where('name', 'like', "%{$query}%")->orWhere('description', 'like', "%{$query}%"))
                ->with(['county', 'category'])
                ->take(10)
                ->get()
                ->map(fn ($item) => ['type' => 'attraction', 'item' => $item]);

            $businesses = Business::where('status', 'published')
                ->where(fn ($q) => $q->where('name', 'like', "%{$query}%")->orWhere('description', 'like', "%{$query}%"))
                ->with(['county', 'category'])
                ->take(10)
                ->get()
                ->map(fn ($item) => ['type' => 'business', 'item' => $item]);

            $accommodations = Accommodation::where('status', 'published')
                ->where(fn ($q) => $q->where('name', 'like', "%{$query}%")->orWhere('description', 'like', "%{$query}%"))
                ->with(['county', 'category'])
                ->take(10)
                ->get()
                ->map(fn ($item) => ['type' => 'accommodation', 'item' => $item]);

            $articles = Article::where('status', 'published')
                ->where(fn ($q) => $q->where('title', 'like', "%{$query}%")->orWhere('excerpt', 'like', "%{$query}%"))
                ->with(['county', 'category', 'author'])
                ->take(10)
                ->get()
                ->map(fn ($item) => ['type' => 'article', 'item' => $item]);

            $results = $attractions->concat($businesses)->concat($accommodations)->concat($articles);
        }

        return view('search.index', compact('query', 'results'));
    }
}
