<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Article;
use App\Models\Attraction;
use App\Models\Business;
use App\Models\County;
use App\Models\Event;
use App\Models\Institution;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $counties = County::where('is_active', true)->get();
        $attractions = Attraction::where('status', 'published')->select('slug', 'updated_at')->get();
        $accommodations = Accommodation::where('status', 'published')->select('slug', 'updated_at')->get();
        $events = Event::where('status', 'published')->select('slug', 'updated_at')->get();
        $businesses = Business::where('status', 'published')->select('slug', 'updated_at')->get();
        $articles = Article::where('status', 'published')->select('slug', 'updated_at')->get();
        $institutions = Institution::where('status', 'published')->select('slug', 'updated_at')->get();
        $services = Service::where('status', 'published')->select('slug', 'updated_at')->get();

        $content = view('sitemap', compact(
            'counties',
            'attractions',
            'accommodations',
            'events',
            'businesses',
            'articles',
            'institutions',
            'services',
        ))->render();

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }
}
