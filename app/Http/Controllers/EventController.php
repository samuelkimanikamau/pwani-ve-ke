<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\County;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::where('status', 'published')
            ->where('starts_at', '>=', now())
            ->with(['county', 'category']);

        if ($request->filled('county')) {
            $query->whereHas('county', fn ($q) => $q->where('slug', $request->county));
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('free')) {
            $query->where('is_free', true);
        }

        $events = $query->orderBy('starts_at', 'asc')->paginate(12)->withQueryString();

        $counties = County::where('is_active', true)->orderBy('name')->get();
        $categories = Category::where('type', 'event')->where('is_active', true)->orderBy('name')->get();

        return view('events.index', compact('events', 'counties', 'categories'));
    }

    public function show(Event $event)
    {
        abort_unless($event->status === 'published', 404);

        $event->load(['county', 'category']);

        $related = Event::where('status', 'published')
            ->where('id', '!=', $event->id)
            ->where('starts_at', '>=', now())
            ->where(fn ($q) => $q->where('county_id', $event->county_id)->orWhere('category_id', $event->category_id))
            ->with(['county', 'category'])
            ->orderBy('starts_at', 'asc')
            ->take(4)
            ->get();

        return view('events.show', compact('event', 'related'));
    }
}
