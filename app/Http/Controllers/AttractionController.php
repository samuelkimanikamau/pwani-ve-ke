<?php

namespace App\Http\Controllers;

use App\Models\Attraction;
use App\Models\Category;
use App\Models\County;
use Illuminate\Http\Request;

class AttractionController extends Controller
{
    public function index(Request $request)
    {
        $query = Attraction::where('status', 'published')
            ->with(['county', 'category']);

        if ($request->filled('county')) {
            $query->whereHas('county', fn ($q) => $q->where('slug', $request->county));
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        $attractions = $query->latest()->paginate(12)->withQueryString();

        $counties = County::where('is_active', true)->orderBy('name')->get();
        $categories = Category::where('type', 'attraction')->where('is_active', true)->orderBy('name')->get();

        return view('attractions.index', compact('attractions', 'counties', 'categories'));
    }

    public function show(Attraction $attraction)
    {
        abort_unless($attraction->status === 'published', 404);

        $attraction->load(['county', 'category', 'reviews' => fn ($q) => $q->where('status', 'approved')->latest()]);
        $attraction->increment('views_count');

        $related = Attraction::where('status', 'published')
            ->where('id', '!=', $attraction->id)
            ->where(fn ($q) => $q->where('county_id', $attraction->county_id)->orWhere('category_id', $attraction->category_id))
            ->with(['county', 'category'])
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('attractions.show', compact('attraction', 'related'));
    }
}
