<?php

namespace App\Http\Controllers;

use App\Models\County;
use Illuminate\View\View;

class CountyController extends Controller
{
    public function index(): View
    {
        $counties = County::where('is_active', true)
            ->withCount([
                'attractions' => fn ($q) => $q->where('status', 'published'),
                'businesses' => fn ($q) => $q->where('status', 'published'),
                'accommodations' => fn ($q) => $q->where('status', 'published'),
                'events' => fn ($q) => $q->where('status', 'published'),
            ])
            ->get();

        return view('counties.index', compact('counties'));
    }

    public function show(County $county): View
    {
        abort_unless($county->is_active, 404);

        $county->load([
            'attractions' => fn ($q) => $q->where('status', 'published')->with('category')->latest()->take(4),
            'businesses' => fn ($q) => $q->where('status', 'published')->with('category')->latest()->take(4),
            'accommodations' => fn ($q) => $q->where('status', 'published')->with('category')->latest()->take(4),
            'events' => fn ($q) => $q->where('status', 'published')->where('starts_at', '>', now())->with('category')->orderBy('starts_at')->take(4),
            'institutions' => fn ($q) => $q->where('status', 'published')->with('category')->latest()->take(4),
            'articles' => fn ($q) => $q->where('status', 'published')->with(['category', 'author'])->latest('published_at')->take(4),
        ]);

        $county->loadCount([
            'attractions' => fn ($q) => $q->where('status', 'published'),
            'businesses' => fn ($q) => $q->where('status', 'published'),
            'accommodations' => fn ($q) => $q->where('status', 'published'),
            'events' => fn ($q) => $q->where('status', 'published'),
            'institutions' => fn ($q) => $q->where('status', 'published'),
            'articles' => fn ($q) => $q->where('status', 'published'),
        ]);

        return view('counties.show', compact('county'));
    }
}
