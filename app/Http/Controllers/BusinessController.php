<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Category;
use App\Models\County;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function index(Request $request)
    {
        $query = Business::where('status', 'published')
            ->with(['county', 'category']);

        if ($request->filled('county')) {
            $query->whereHas('county', fn ($q) => $q->where('slug', $request->county));
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('verified')) {
            $query->where('is_verified', true);
        }

        $businesses = $query->latest()->paginate(12)->withQueryString();

        $counties = County::where('is_active', true)->orderBy('name')->get();
        $categories = Category::where('type', 'business')->where('is_active', true)->orderBy('name')->get();

        return view('businesses.index', compact('businesses', 'counties', 'categories'));
    }

    public function show(Business $business)
    {
        abort_unless($business->status === 'published', 404);

        $business->load(['county', 'category', 'reviews' => fn ($q) => $q->where('status', 'approved')->latest()]);
        $business->increment('views_count');

        $related = Business::where('status', 'published')
            ->where('id', '!=', $business->id)
            ->where(fn ($q) => $q->where('county_id', $business->county_id)->orWhere('category_id', $business->category_id))
            ->with(['county', 'category'])
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('businesses.show', compact('business', 'related'));
    }
}
