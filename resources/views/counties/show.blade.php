@php
$seoJsonLd = json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'Place',
    'name' => $county->name . ' County',
    'description' => Str::limit($county->description ?? '', 200),
    'url' => route('counties.show', $county),
    'image' => $county->image_url,
    'geo' => $county->latitude ? ['@type' => 'GeoCoordinates', 'latitude' => $county->latitude, 'longitude' => $county->longitude] : null,
    'address' => ['@type' => 'PostalAddress', 'addressRegion' => $county->name, 'addressCountry' => 'KE'],
    'containedInPlace' => ['@type' => 'Country', 'name' => 'Kenya'],
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
$countyMetaDesc = Str::limit($county->description, 160) ?: 'Explore ' . $county->name . ' County in coastal Kenya. Discover attractions, accommodations, events, and businesses.';
@endphp

<x-layouts.app
    :title="$county->name . ' County - Coastal Kenya'"
    :metaDescription="$countyMetaDesc"
    :ogImage="$county->image_url"
    :jsonLd="$seoJsonLd"
>
    {{-- County Hero --}}
    <x-hero
        :title="$county->name"
        :subtitle="$county->capital ? 'Capital: ' . $county->capital : null"
        :image="$county->image_url"
    >
        <div class="mt-6 flex flex-wrap gap-6 text-sm text-teal-100">
            @if($county->population)
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Pop. {{ number_format($county->population) }}</span>
                </div>
            @endif
            @if($county->area_sq_km)
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    <span>{{ number_format($county->area_sq_km) }} km&sup2;</span>
                </div>
            @endif
            @if($county->governor)
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Gov. {{ $county->governor }}</span>
                </div>
            @endif
        </div>
    </x-hero>

    <x-breadcrumbs :items="[
        ['label' => 'Counties', 'url' => route('counties.index')],
        ['label' => $county->name],
    ]" />

    {{-- County Stats Bar --}}
    <div class="bg-white border-b border-slate-200">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4">
            <div class="grid grid-cols-3 sm:grid-cols-6 gap-4 text-center">
                <div>
                    <span class="block text-2xl font-bold text-teal-700">{{ $county->attractions_count }}</span>
                    <span class="text-xs text-slate-500">Attractions</span>
                </div>
                <div>
                    <span class="block text-2xl font-bold text-teal-700">{{ $county->accommodations_count }}</span>
                    <span class="text-xs text-slate-500">Stays</span>
                </div>
                <div>
                    <span class="block text-2xl font-bold text-teal-700">{{ $county->events_count }}</span>
                    <span class="text-xs text-slate-500">Events</span>
                </div>
                <div>
                    <span class="block text-2xl font-bold text-teal-700">{{ $county->businesses_count }}</span>
                    <span class="text-xs text-slate-500">Businesses</span>
                </div>
                <div>
                    <span class="block text-2xl font-bold text-teal-700">{{ $county->institutions_count }}</span>
                    <span class="text-xs text-slate-500">Institutions</span>
                </div>
                <div>
                    <span class="block text-2xl font-bold text-teal-700">{{ $county->articles_count }}</span>
                    <span class="text-xs text-slate-500">Articles</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Description --}}
    @if($county->description)
        <section class="py-12 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-bold text-slate-900 mb-4">About {{ $county->name }}</h2>
                    <div class="prose prose-slate max-w-none">
                        <p>{{ $county->description }}</p>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Attractions --}}
    @if($county->attractions->isNotEmpty())
        <section class="py-12 bg-slate-50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between mb-8">
                    <h2 class="text-2xl font-bold text-slate-900">Attractions</h2>
                    @if($county->attractions_count > 4)
                        <a href="{{ route('attractions.index', ['county' => $county->slug]) }}" class="inline-flex items-center gap-1 text-teal-600 hover:text-teal-700 font-semibold text-sm transition-colors">
                            View All
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @endif
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($county->attractions as $attraction)
                        <x-cards.attraction-card :attraction="$attraction" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Accommodations --}}
    @if($county->accommodations->isNotEmpty())
        <section class="py-12 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between mb-8">
                    <h2 class="text-2xl font-bold text-slate-900">Where to Stay</h2>
                    @if($county->accommodations_count > 4)
                        <a href="{{ route('accommodations.index', ['county' => $county->slug]) }}" class="inline-flex items-center gap-1 text-teal-600 hover:text-teal-700 font-semibold text-sm transition-colors">
                            View All
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @endif
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($county->accommodations as $accommodation)
                        <x-cards.accommodation-card :accommodation="$accommodation" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Events --}}
    @if($county->events->isNotEmpty())
        <section class="py-12 bg-slate-50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between mb-8">
                    <h2 class="text-2xl font-bold text-slate-900">Upcoming Events</h2>
                    @if($county->events_count > 4)
                        <a href="{{ route('events.index', ['county' => $county->slug]) }}" class="inline-flex items-center gap-1 text-teal-600 hover:text-teal-700 font-semibold text-sm transition-colors">
                            View All
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @endif
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($county->events as $event)
                        <x-cards.event-card :event="$event" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Businesses --}}
    @if($county->businesses->isNotEmpty())
        <section class="py-12 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between mb-8">
                    <h2 class="text-2xl font-bold text-slate-900">Businesses</h2>
                    @if($county->businesses_count > 4)
                        <a href="{{ route('businesses.index', ['county' => $county->slug]) }}" class="inline-flex items-center gap-1 text-teal-600 hover:text-teal-700 font-semibold text-sm transition-colors">
                            View All
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @endif
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($county->businesses as $business)
                        <x-cards.business-card :business="$business" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Institutions --}}
    @if($county->institutions->isNotEmpty())
        <section class="py-12 bg-slate-50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between mb-8">
                    <h2 class="text-2xl font-bold text-slate-900">Institutions</h2>
                    @if($county->institutions_count > 4)
                        <a href="{{ route('institutions.index', ['county' => $county->slug]) }}" class="inline-flex items-center gap-1 text-teal-600 hover:text-teal-700 font-semibold text-sm transition-colors">
                            View All
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @endif
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($county->institutions as $institution)
                        <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition ring-1 ring-slate-200/60 p-5">
                            <div class="flex items-start gap-3">
                                @if($institution->image_url)
                                    <img src="{{ $institution->image_url }}" alt="{{ $institution->name }}" class="w-12 h-12 rounded-lg object-cover shrink-0">
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-teal-50 flex items-center justify-center shrink-0">
                                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z"/></svg>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <h3 class="font-semibold text-slate-800 line-clamp-1">{{ $institution->name }}</h3>
                                    @if($institution->type)
                                        <span class="text-xs text-slate-500 capitalize">{{ $institution->type }}</span>
                                    @endif
                                    @if($institution->is_verified)
                                        <span class="inline-flex items-center text-xs text-teal-600 ml-1">
                                            <svg class="w-3.5 h-3.5 mr-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.403 12.652a3 3 0 010-5.304 3 3 0 00-3.75-3.751 3 3 0 00-5.305 0 3 3 0 00-3.751 3.75 3 3 0 000 5.305 3 3 0 003.75 3.751 3 3 0 005.305 0 3 3 0 003.751-3.75zm-2.546-4.46a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                                            Verified
                                        </span>
                                    @endif
                                </div>
                            </div>
                            @if($institution->description)
                                <p class="mt-3 text-sm text-slate-600 line-clamp-2">{{ Str::limit($institution->description, 100) }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Articles --}}
    @if($county->articles->isNotEmpty())
        <section class="py-12 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between mb-8">
                    <h2 class="text-2xl font-bold text-slate-900">Latest Articles</h2>
                    @if($county->articles_count > 4)
                        <a href="{{ route('articles.index', ['county' => $county->slug]) }}" class="inline-flex items-center gap-1 text-teal-600 hover:text-teal-700 font-semibold text-sm transition-colors">
                            View All
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @endif
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($county->articles as $article)
                        <x-cards.article-card :article="$article" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
