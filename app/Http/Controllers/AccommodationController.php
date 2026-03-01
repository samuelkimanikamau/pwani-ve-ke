<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Category;
use App\Models\County;
use Illuminate\Http\Request;

class AccommodationController extends Controller
{
    public function index(Request $request)
    {
        $query = Accommodation::where('status', 'published')
            ->with(['county', 'category']);

        if ($request->filled('county')) {
            $query->whereHas('county', fn ($q) => $q->where('slug', $request->county));
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('stars')) {
            $query->where('star_rating', $request->integer('stars'));
        }

        $accommodations = $query->latest()->paginate(12)->withQueryString();

        $counties = County::where('is_active', true)->orderBy('name')->get();
        $categories = Category::where('type', 'accommodation')->where('is_active', true)->orderBy('name')->get();

        return view('accommodations.index', compact('accommodations', 'counties', 'categories'));
    }

    public function show(Accommodation $accommodation)
    {
        abort_unless($accommodation->status === 'published', 404);

        $accommodation->load(['county', 'category', 'reviews' => fn ($q) => $q->where('status', 'approved')->latest()]);
        $accommodation->increment('views_count');

        $related = Accommodation::where('status', 'published')
            ->where('id', '!=', $accommodation->id)
            ->where(fn ($q) => $q->where('county_id', $accommodation->county_id)->orWhere('category_id', $accommodation->category_id))
            ->with(['county', 'category'])
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('accommodations.show', compact('accommodation', 'related'));
    }
}
