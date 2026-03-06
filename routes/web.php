<?php

use App\Http\Controllers\AccommodationController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AttractionController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\CountyController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TripPlannerController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Counties
Route::get('/counties', [CountyController::class, 'index'])->name('counties.index');
Route::get('/counties/{county:slug}', [CountyController::class, 'show'])->name('counties.show');

// Search
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Static pages
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Tourism routes
Route::get('/attractions', [AttractionController::class, 'index'])->name('attractions.index');
Route::get('/attractions/{attraction:slug}', [AttractionController::class, 'show'])->name('attractions.show');

Route::get('/accommodations', [AccommodationController::class, 'index'])->name('accommodations.index');
Route::get('/accommodations/{accommodation:slug}', [AccommodationController::class, 'show'])->name('accommodations.show');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event:slug}', [EventController::class, 'show'])->name('events.show');

// Businesses
Route::get('/businesses', [BusinessController::class, 'index'])->name('businesses.index');
Route::get('/businesses/{business:slug}', [BusinessController::class, 'show'])->name('businesses.show');

// Articles & News
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

// Institutions
Route::get('/institutions', [InstitutionController::class, 'index'])->name('institutions.index');
Route::get('/institutions/{institution:slug}', [InstitutionController::class, 'show'])->name('institutions.show');

// Government Services
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

// Trip Planner
Route::get('/trip-planner', [TripPlannerController::class, 'index'])->name('trip-planner');
Route::get('/trips/{trip:uuid}', [TripPlannerController::class, 'show'])->name('trips.show');
