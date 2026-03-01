<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\County;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::where('status', 'published')
            ->with(['county', 'category']);

        if ($request->filled('county')) {
            $query->whereHas('county', fn ($q) => $q->where('slug', $request->county));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $services = $query->latest()->paginate(12)->withQueryString();

        $counties = County::where('is_active', true)->orderBy('name')->get();
        $types = ['county_government' => 'County Government', 'healthcare' => 'Healthcare', 'emergency' => 'Emergency'];

        return view('services.index', compact('services', 'counties', 'types'));
    }

    public function show(Service $service)
    {
        abort_unless($service->status === 'published', 404);

        $service->load(['county', 'category']);

        $related = Service::where('status', 'published')
            ->where('id', '!=', $service->id)
            ->where(fn ($q) => $q->where('county_id', $service->county_id)->orWhere('type', $service->type))
            ->with(['county', 'category'])
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('services.show', compact('service', 'related'));
    }
}
