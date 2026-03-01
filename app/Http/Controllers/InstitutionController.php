<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\County;
use App\Models\Institution;
use Illuminate\Http\Request;

class InstitutionController extends Controller
{
    public function index(Request $request)
    {
        $query = Institution::where('status', 'published')
            ->with(['county', 'category']);

        if ($request->filled('county')) {
            $query->whereHas('county', fn ($q) => $q->where('slug', $request->county));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $institutions = $query->latest()->paginate(12)->withQueryString();

        $counties = County::where('is_active', true)->orderBy('name')->get();
        $types = ['school' => 'School', 'hospital' => 'Hospital', 'university' => 'University', 'tvet' => 'TVET'];

        return view('institutions.index', compact('institutions', 'counties', 'types'));
    }

    public function show(Institution $institution)
    {
        abort_unless($institution->status === 'published', 404);

        $institution->load(['county', 'category']);

        $related = Institution::where('status', 'published')
            ->where('id', '!=', $institution->id)
            ->where(fn ($q) => $q->where('county_id', $institution->county_id)->orWhere('type', $institution->type))
            ->with(['county', 'category'])
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('institutions.show', compact('institution', 'related'));
    }
}
