@php
$seoJsonLd = json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'TouristAttraction',
    'name' => $attraction->name,
    'description' => Str::limit($attraction->description ?? '', 200),
    'url' => route('attractions.show', $attraction),
    'image' => $attraction->image_url,
    'address' => $attraction->county ? ['@type' => 'PostalAddress', 'addressRegion' => $attraction->county->name, 'addressCountry' => 'KE'] : null,
    'geo' => $attraction->latitude ? ['@type' => 'GeoCoordinates', 'latitude' => $attraction->latitude, 'longitude' => $attraction->longitude] : null,
    'isAccessibleForFree' => $attraction->entry_fee ? false : true,
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<x-layouts.app
    :title="$attraction->name . ($attraction->county ? ' - ' . $attraction->county->name : '')"
    :metaDescription="Str::limit($attraction->description ?? $attraction->content, 160)"
    :ogImage="$attraction->image_url"
    ogType="place"
    :jsonLd="$seoJsonLd"
>
    {{-- Breadcrumbs --}}
    <div class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8">
            <nav class="text-sm text-slate-500">
                <a href="{{ url('/') }}" class="hover:text-teal-600">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('attractions.index') }}" class="hover:text-teal-600">Attractions</a>
                <span class="mx-2">/</span>
                <span class="text-slate-800">{{ $attraction->name }}</span>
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
                        @if($attraction->image_url)
                            <img src="{{ $attraction->image_url }}" alt="{{ $attraction->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center text-slate-400">
                                <svg class="h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z" /></svg>
                            </div>
                        @endif
                    </div>

                    {{-- Gallery --}}
                    @if($attraction->gallery_urls && count($attraction->gallery_urls))
                        <div class="mt-4 grid grid-cols-4 gap-2">
                            @foreach(array_slice($attraction->gallery_urls, 0, 4) as $imageUrl)
                                <div class="aspect-square overflow-hidden rounded-lg bg-slate-200">
                                    <img src="{{ $imageUrl }}" alt="" class="h-full w-full object-cover">
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Title & Meta --}}
                    <div class="mt-6">
                        <h1 class="text-3xl font-bold text-slate-800">{{ $attraction->name }}</h1>
                        <div class="mt-3 flex flex-wrap items-center gap-3">
                            @if($attraction->county)
                                <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    {{ $attraction->county->name }}
                                </span>
                            @endif
                            @if($attraction->category)
                                <span class="rounded-full bg-teal-50 px-3 py-1 text-sm font-medium text-teal-700">{{ $attraction->category->name }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- Description --}}
                    @if($attraction->description)
                        <p class="mt-4 text-lg text-slate-600">{{ $attraction->description }}</p>
                    @endif

                    {{-- Content --}}
                    @if($attraction->content)
                        <div class="prose prose-slate mt-6 max-w-none">
                            {!! $attraction->content !!}
                        </div>
                    @endif

                    {{-- Reviews --}}
                    @if($attraction->reviews->count())
                        <div class="mt-10 border-t border-slate-200 pt-8">
                            <h2 class="text-xl font-bold text-slate-800">Reviews ({{ $attraction->reviews->count() }})</h2>
                            <div class="mt-4 space-y-4">
                                @foreach($attraction->reviews as $review)
                                    <div class="rounded-lg bg-white p-4 shadow-sm">
                                        <div class="flex items-center justify-between">
                                            <span class="font-medium text-slate-800">{{ $review->reviewer_name ?? 'Anonymous' }}</span>
                                            <div class="text-amber-500">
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
                        {{-- Practical Info --}}
                        <div class="rounded-xl bg-white p-6 shadow-sm">
                            <h3 class="text-lg font-semibold text-slate-800">Practical Information</h3>
                            <dl class="mt-4 space-y-4">
                                @if($attraction->entry_fee)
                                    <div>
                                        <dt class="text-sm font-medium text-slate-500">Entry Fee</dt>
                                        <dd class="mt-1 text-lg font-semibold text-teal-600">{{ $attraction->entry_fee_currency ?? 'KES' }} {{ number_format($attraction->entry_fee) }}</dd>
                                    </div>
                                @endif

                                @if($attraction->opening_hours)
                                    <div>
                                        <dt class="text-sm font-medium text-slate-500">Opening Hours</dt>
                                        <dd class="mt-1 space-y-1 text-sm text-slate-700">
                                            @foreach($attraction->opening_hours as $day => $hours)
                                                <div class="flex justify-between">
                                                    <span class="font-medium">{{ ucfirst($day) }}</span>
                                                    <span>{{ $hours }}</span>
                                                </div>
                                            @endforeach
                                        </dd>
                                    </div>
                                @endif

                                @if($attraction->address)
                                    <div>
                                        <dt class="text-sm font-medium text-slate-500">Address</dt>
                                        <dd class="mt-1 text-sm text-slate-700">{{ $attraction->address }}</dd>
                                    </div>
                                @endif

                                @if($attraction->phone)
                                    <div>
                                        <dt class="text-sm font-medium text-slate-500">Phone</dt>
                                        <dd class="mt-1"><a href="tel:{{ $attraction->phone }}" class="text-sm text-teal-600 hover:text-teal-700">{{ $attraction->phone }}</a></dd>
                                    </div>
                                @endif

                                @if($attraction->email)
                                    <div>
                                        <dt class="text-sm font-medium text-slate-500">Email</dt>
                                        <dd class="mt-1"><a href="mailto:{{ $attraction->email }}" class="text-sm text-teal-600 hover:text-teal-700">{{ $attraction->email }}</a></dd>
                                    </div>
                                @endif

                                @if($attraction->website)
                                    <div>
                                        <dt class="text-sm font-medium text-slate-500">Website</dt>
                                        <dd class="mt-1"><a href="{{ $attraction->website }}" target="_blank" rel="noopener noreferrer" class="text-sm text-teal-600 hover:text-teal-700">Visit website</a></dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Related Attractions --}}
    @if($related->count())
        <section class="border-t border-slate-200 bg-slate-50 py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-slate-800">Related Attractions</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($related as $item)
                        <x-cards.attraction-card :attraction="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
