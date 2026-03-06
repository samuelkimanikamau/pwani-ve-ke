@php
$homeJsonLd = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => 'Discover Pwani',
    'url' => config('app.url'),
    'description' => 'Explore Kenya\'s stunning coastal counties - attractions, accommodations, events, and businesses.',
    'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => ['@type' => 'EntryPoint', 'urlTemplate' => config('app.url') . '/search?q={search_term_string}'],
        'query-input' => 'required name=search_term_string',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<x-layouts.app
    title="Explore Kenya's Coastal Paradise"
    metaDescription="Discover the beauty, culture, and opportunities across Mombasa, Kwale, Kilifi, Tana River, Lamu, and Taita Taveta. Find attractions, accommodations, events, and businesses on Kenya's Indian Ocean coast."
    ogType="website"
    :jsonLd="$homeJsonLd"
>
    {{-- Hero Section --}}
    <section class="relative overflow-hidden min-h-[520px] flex items-center">
        <div class="absolute inset-0 bg-gradient-to-br from-teal-900 via-teal-800 to-emerald-700"></div>
        {{-- Decorative pattern --}}
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="hero-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1.5" fill="white"/></pattern></defs><rect width="100%" height="100%" fill="url(#hero-pattern)"/></svg>
        </div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-20 text-center w-full">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight">
                Discover Kenya's<br>
                <span class="text-teal-300">Coastal Paradise</span>
            </h1>
            <p class="mt-6 text-lg sm:text-xl text-teal-100 max-w-2xl mx-auto">
                Explore the beauty, culture, and opportunities across the six stunning counties of Kenya's Pwani region along the Indian Ocean.
            </p>
            <div class="mt-10 max-w-xl mx-auto">
                <form action="{{ route('search') }}" method="GET" class="flex rounded-xl bg-white/95 backdrop-blur-sm shadow-xl overflow-hidden">
                    <input type="text" name="q" placeholder="Search attractions, hotels, events, businesses..." class="flex-1 px-5 py-4 text-slate-700 placeholder-slate-400 border-0 focus:ring-0 focus:outline-none bg-transparent text-base">
                    <button type="submit" class="px-6 bg-teal-600 hover:bg-teal-700 text-white font-semibold transition-colors flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span class="hidden sm:inline">Search</span>
                    </button>
                </form>
            </div>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('counties.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-white/15 hover:bg-white/25 backdrop-blur-sm text-white px-5 py-2.5 text-sm font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    Explore Counties
                </a>
                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/30 hover:bg-white/10 text-white px-5 py-2.5 text-sm font-medium transition-colors">
                    Learn More
                </a>
            </div>
        </div>
    </section>

    {{-- Counties Section --}}
    <section class="py-16 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Explore Our Counties</h2>
                    <p class="mt-2 text-slate-600">Six unique counties along Kenya's beautiful coastline</p>
                </div>
                <a href="{{ route('counties.index') }}" class="hidden sm:inline-flex items-center gap-1 text-teal-600 hover:text-teal-700 font-semibold text-sm transition-colors">
                    View All
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            @if($counties->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($counties as $county)
                        <x-cards.county-card :county="$county" />
                    @endforeach
                </div>
            @else
                <x-empty-state title="Counties coming soon" message="We're preparing information about the coastal counties. Check back soon!" icon="map" />
            @endif
            <div class="mt-6 text-center sm:hidden">
                <a href="{{ route('counties.index') }}" class="inline-flex items-center gap-1 text-teal-600 hover:text-teal-700 font-semibold text-sm">
                    View All Counties
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- Featured Attractions --}}
    @if($featuredAttractions->isNotEmpty())
        <section class="py-16 bg-slate-50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Featured Attractions</h2>
                        <p class="mt-2 text-slate-600">Must-visit destinations across the coast</p>
                    </div>
                    <a href="{{ route('attractions.index') }}" class="hidden sm:inline-flex items-center gap-1 text-teal-600 hover:text-teal-700 font-semibold text-sm transition-colors">
                        View All
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($featuredAttractions as $attraction)
                        <x-cards.attraction-card :attraction="$attraction" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Where to Stay --}}
    @if($featuredAccommodations->isNotEmpty())
        <section class="py-16 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Where to Stay</h2>
                        <p class="mt-2 text-slate-600">Top-rated accommodations for your coastal getaway</p>
                    </div>
                    <a href="{{ route('accommodations.index') }}" class="hidden sm:inline-flex items-center gap-1 text-teal-600 hover:text-teal-700 font-semibold text-sm transition-colors">
                        View All
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($featuredAccommodations as $accommodation)
                        <x-cards.accommodation-card :accommodation="$accommodation" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Upcoming Events --}}
    @if($upcomingEvents->isNotEmpty())
        <section class="py-16 bg-slate-50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Upcoming Events</h2>
                        <p class="mt-2 text-slate-600">Don't miss what's happening along the coast</p>
                    </div>
                    <a href="{{ route('events.index') }}" class="hidden sm:inline-flex items-center gap-1 text-teal-600 hover:text-teal-700 font-semibold text-sm transition-colors">
                        View All
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($upcomingEvents as $event)
                        <x-cards.event-card :event="$event" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Business Directory --}}
    @if($featuredBusinesses->isNotEmpty())
        <section class="py-16 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Business Directory</h2>
                        <p class="mt-2 text-slate-600">Featured businesses across the Pwani region</p>
                    </div>
                    <a href="{{ route('businesses.index') }}" class="hidden sm:inline-flex items-center gap-1 text-teal-600 hover:text-teal-700 font-semibold text-sm transition-colors">
                        View All
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($featuredBusinesses as $business)
                        <x-cards.business-card :business="$business" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Latest Stories --}}
    @if($latestArticles->isNotEmpty())
        <section class="py-16 bg-slate-50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Latest Stories</h2>
                        <p class="mt-2 text-slate-600">News, guides, and stories from the coast</p>
                    </div>
                    <a href="{{ route('articles.index') }}" class="hidden sm:inline-flex items-center gap-1 text-teal-600 hover:text-teal-700 font-semibold text-sm transition-colors">
                        View All
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($latestArticles as $article)
                        <x-cards.article-card :article="$article" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- AI Trip Planner CTA --}}
    <section class="py-16 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-teal-900 via-teal-800 to-emerald-700 px-8 py-12 sm:px-12 sm:py-16">
                <div class="absolute inset-0 opacity-10">
                    <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="ai-pattern" x="0" y="0" width="30" height="30" patternUnits="userSpaceOnUse"><circle cx="15" cy="15" r="1" fill="white"/></pattern></defs><rect width="100%" height="100%" fill="url(#ai-pattern)"/></svg>
                </div>
                <div class="relative flex flex-col lg:flex-row items-center gap-8">
                    <div class="flex-1 text-center lg:text-left">
                        <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm rounded-full px-4 py-1.5 mb-4">
                            <svg class="w-4 h-4 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
                            <span class="text-sm font-medium text-teal-100">AI-Powered</span>
                        </div>
                        <h2 class="text-3xl sm:text-4xl font-bold text-white">Plan Your Trip with AI</h2>
                        <p class="mt-4 text-lg text-teal-100 max-w-xl">
                            Tell us your preferences and our AI assistant will create a personalized day-by-day itinerary using real attractions, accommodations, and experiences from across the coast.
                        </p>
                        <ul class="mt-6 space-y-2">
                            <li class="flex items-center gap-2 text-teal-200 text-sm">
                                <svg class="w-5 h-5 text-teal-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                Personalized itineraries based on your interests
                            </li>
                            <li class="flex items-center gap-2 text-teal-200 text-sm">
                                <svg class="w-5 h-5 text-teal-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                Real listings with booking links
                            </li>
                            <li class="flex items-center gap-2 text-teal-200 text-sm">
                                <svg class="w-5 h-5 text-teal-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                Share your trip plans with friends
                            </li>
                        </ul>
                    </div>
                    <div class="shrink-0">
                        <a href="{{ route('trip-planner') }}" class="inline-flex items-center gap-3 bg-white text-teal-700 hover:bg-teal-50 font-bold px-8 py-4 rounded-xl transition-colors shadow-xl text-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
                            Start Planning
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Banner --}}
    <section class="py-16 bg-gradient-to-r from-teal-700 via-teal-600 to-emerald-600">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl sm:text-4xl font-bold text-white">Ready to Explore the Coast?</h2>
            <p class="mt-4 text-lg text-teal-100 max-w-xl mx-auto">
                From pristine beaches to historic ruins, from vibrant markets to world-class resorts -- the Pwani region has something for everyone.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('attractions.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-white text-teal-700 hover:bg-teal-50 px-6 py-3 font-semibold transition-colors shadow-lg">
                    Browse Attractions
                </a>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-lg border-2 border-white/50 text-white hover:bg-white/10 px-6 py-3 font-semibold transition-colors">
                    Get in Touch
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
