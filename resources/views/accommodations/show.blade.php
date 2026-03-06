@php
$seoJsonLd = json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'LodgingBusiness',
    'name' => $accommodation->name,
    'description' => Str::limit($accommodation->description ?? '', 200),
    'url' => route('accommodations.show', $accommodation),
    'image' => $accommodation->image_url,
    'starRating' => $accommodation->star_rating ? ['@type' => 'Rating', 'ratingValue' => $accommodation->star_rating] : null,
    'priceRange' => $accommodation->price_from ? 'KES ' . number_format($accommodation->price_from) . ' - ' . number_format($accommodation->price_to) : null,
    'address' => $accommodation->county ? ['@type' => 'PostalAddress', 'addressRegion' => $accommodation->county->name, 'addressCountry' => 'KE'] : null,
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<x-layouts.app
    :title="$accommodation->name . ($accommodation->county ? ' - ' . $accommodation->county->name : '')"
    :metaDescription="Str::limit($accommodation->description ?? $accommodation->content, 160)"
    :ogImage="$accommodation->image_url"
    ogType="hotel"
    :jsonLd="$seoJsonLd"
>
    {{-- Breadcrumbs --}}
    <div class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8">
            <nav class="text-sm text-slate-500">
                <a href="{{ url('/') }}" class="hover:text-teal-600">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('accommodations.index') }}" class="hover:text-teal-600">Accommodations</a>
                <span class="mx-2">/</span>
                <span class="text-slate-800">{{ $accommodation->name }}</span>
            </nav>
        </div>
    </div>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-3 lg:gap-10">
                {{-- Main Content --}}
                <div class="lg:col-span-2">
                    {{-- Featured Image --}}
                    <div class="aspect-[16/9] overflow-hidden rounded-xl bg-slate-200">
                        @if($accommodation->image_url)
                            <img src="{{ $accommodation->image_url }}" alt="{{ $accommodation->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center text-slate-400">
                                <svg class="h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 7.5h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" /></svg>
                            </div>
                        @endif
                    </div>

                    {{-- Gallery --}}
                    @if($accommodation->gallery_urls && count($accommodation->gallery_urls))
                        <div class="mt-4 grid grid-cols-4 gap-2">
                            @foreach(array_slice($accommodation->gallery_urls, 0, 4) as $imageUrl)
                                <div class="aspect-square overflow-hidden rounded-lg bg-slate-200">
                                    <img src="{{ $imageUrl }}" alt="" class="h-full w-full object-cover">
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Title & Meta --}}
                    <div class="mt-6">
                        <div class="flex items-start justify-between">
                            <h1 class="text-3xl font-bold text-slate-800">{{ $accommodation->name }}</h1>
                            @if($accommodation->star_rating)
                                <div class="text-lg text-amber-500">
                                    @for($i = 0; $i < $accommodation->star_rating; $i++)
                                        &#9733;
                                    @endfor
                                </div>
                            @endif
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-3">
                            @if($accommodation->county)
                                <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    {{ $accommodation->county->name }}
                                </span>
                            @endif
                            @if($accommodation->category)
                                <span class="rounded-full bg-teal-50 px-3 py-1 text-sm font-medium text-teal-700">{{ $accommodation->category->name }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- Description --}}
                    @if($accommodation->description)
                        <p class="mt-4 text-lg text-slate-600">{{ $accommodation->description }}</p>
                    @endif

                    {{-- Content --}}
                    @if($accommodation->content)
                        <div class="prose prose-slate mt-6 max-w-none">
                            {!! $accommodation->content !!}
                        </div>
                    @endif

                    {{-- Amenities --}}
                    @if($accommodation->amenities && count($accommodation->amenities))
                        <div class="mt-8 border-t border-slate-200 pt-6">
                            <h2 class="text-xl font-bold text-slate-800">Amenities</h2>
                            <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-3">
                                @foreach($accommodation->amenities as $amenity)
                                    <div class="flex items-center gap-2 text-sm text-slate-600">
                                        <svg class="h-4 w-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                        {{ $amenity }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Reviews --}}
                    @if($accommodation->reviews->count())
                        <div class="mt-10 border-t border-slate-200 pt-8">
                            <h2 class="text-xl font-bold text-slate-800">Reviews ({{ $accommodation->reviews->count() }})</h2>
                            <div class="mt-4 space-y-4">
                                @foreach($accommodation->reviews as $review)
                                    <div class="rounded-lg bg-white p-4 shadow-sm">
                                        <div class="flex items-center justify-between">
                                            <span class="font-medium text-slate-800">{{ $review->reviewer_name ?? 'Anonymous' }}</span>
                                            <div>
                                                @for($i = 1; $i <= 5; $i++)
                                                    <span class="{{ $i <= $review->rating ? 'text-amber-500' : 'text-slate-300' }}">&#9733;</span>
                                                @endfor
                                            </div>
                                        </div>
                                        @if($review->comment)
                                            <p class="mt-2 text-sm text-slate-600">{{ $review->comment }}</p>
                                        @endif
                                        <p class="mt-2 text-xs text-slate-400">{{ $review->created_at->diffForHumans() }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="mt-8 lg:mt-0">
                    <div class="sticky top-6 space-y-6">
                        {{-- Pricing --}}
                        <div class="rounded-xl bg-white p-6 shadow-sm">
                            <h3 class="text-lg font-semibold text-slate-800">Pricing</h3>
                            @if($accommodation->price_from)
                                <p class="mt-2 text-2xl font-bold text-teal-600">
                                    {{ $accommodation->price_currency ?? 'KES' }} {{ number_format($accommodation->price_from) }}
                                    @if($accommodation->price_to)
                                        - {{ number_format($accommodation->price_to) }}
                                    @endif
                                </p>
                                <p class="text-sm text-slate-500">per night</p>
                            @else
                                <p class="mt-2 text-sm text-slate-500">Contact for pricing</p>
                            @endif

                            @if($accommodation->booking_url)
                                <a href="{{ $accommodation->booking_url }}" target="_blank" rel="noopener noreferrer" class="mt-4 block w-full rounded-lg bg-teal-600 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-teal-700">
                                    Book Now
                                </a>
                            @endif
                        </div>

                        {{-- Contact Info --}}
                        <div class="rounded-xl bg-white p-6 shadow-sm">
                            <h3 class="text-lg font-semibold text-slate-800">Contact Information</h3>
                            <dl class="mt-4 space-y-4">
                                @if($accommodation->address)
                                    <div>
                                        <dt class="text-sm font-medium text-slate-500">Address</dt>
                                        <dd class="mt-1 text-sm text-slate-700">{{ $accommodation->address }}</dd>
                                    </div>
                                @endif

                                @if($accommodation->phone)
                                    <div>
                                        <dt class="text-sm font-medium text-slate-500">Phone</dt>
                                        <dd class="mt-1"><a href="tel:{{ $accommodation->phone }}" class="text-sm text-teal-600 hover:text-teal-700">{{ $accommodation->phone }}</a></dd>
                                    </div>
                                @endif

                                @if($accommodation->email)
                                    <div>
                                        <dt class="text-sm font-medium text-slate-500">Email</dt>
                                        <dd class="mt-1"><a href="mailto:{{ $accommodation->email }}" class="text-sm text-teal-600 hover:text-teal-700">{{ $accommodation->email }}</a></dd>
                                    </div>
                                @endif

                                @if($accommodation->website)
                                    <div>
                                        <dt class="text-sm font-medium text-slate-500">Website</dt>
                                        <dd class="mt-1"><a href="{{ $accommodation->website }}" target="_blank" rel="noopener noreferrer" class="text-sm text-teal-600 hover:text-teal-700">Visit website</a></dd>
                                    </div>
                                @endif

                                @if($accommodation->rooms_count)
                                    <div>
                                        <dt class="text-sm font-medium text-slate-500">Rooms</dt>
                                        <dd class="mt-1 text-sm text-slate-700">{{ $accommodation->rooms_count }} rooms</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Related Accommodations --}}
    @if($related->count())
        <section class="border-t border-slate-200 bg-slate-50 py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-slate-800">Related Accommodations</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($related as $item)
                        <x-cards.accommodation-card :accommodation="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
