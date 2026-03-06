@php
$seoJsonLd = json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'LocalBusiness',
    'name' => $business->name,
    'description' => Str::limit($business->description ?? '', 200),
    'url' => route('businesses.show', $business),
    'image' => $business->image_url,
    'telephone' => $business->phone ?? null,
    'email' => $business->email ?? null,
    'address' => $business->county ? ['@type' => 'PostalAddress', 'streetAddress' => $business->address ?? '', 'addressRegion' => $business->county->name, 'addressCountry' => 'KE'] : null,
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<x-layouts.app
    :title="$business->name . ($business->county ? ' - ' . $business->county->name : '')"
    :metaDescription="Str::limit($business->description ?? $business->content, 160)"
    :ogImage="$business->image_url"
    ogType="business.business"
    :jsonLd="$seoJsonLd"
>
    <!-- Hero Image -->
    <section class="relative h-64 bg-slate-200 sm:h-80 lg:h-96">
        @if($business->image_url)
            <img src="{{ $business->image_url }}" alt="{{ $business->name }}" class="h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-pwani-800 to-pwani-950"></div>
        @endif
        <div class="absolute bottom-0 left-0 right-0">
            <div class="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
                <div class="flex items-center gap-2">
                    @if($business->listing_tier && $business->listing_tier !== 'basic')
                        <span class="rounded-full bg-amber-500 px-3 py-1 text-xs font-semibold text-white capitalize">{{ $business->listing_tier }}</span>
                    @endif
                    @if($business->is_verified)
                        <span class="inline-flex items-center gap-1 rounded-full bg-teal-500 px-3 py-1 text-xs font-semibold text-white">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.403 12.652a3 3 0 010-5.304 3 3 0 00-1.39-3.456 3 3 0 00-3.753-.745 3 3 0 00-4.52 0 3 3 0 00-3.752.745 3 3 0 00-1.391 3.456 3 3 0 010 5.304 3 3 0 001.39 3.456 3 3 0 003.753.745 3 3 0 004.52 0 3 3 0 003.752-.745 3 3 0 001.391-3.456zm-4.097-5.346a.75.75 0 00-1.06-.054l-3.5 3.25a.75.75 0 00-.022 1.082l1.75 1.75a.75.75 0 001.06 0l3.5-3.5a.75.75 0 00-1.06-1.06L10.06 11.31l-.97-.97 3.216-2.988a.75.75 0 00.054-1.06z" clip-rule="evenodd" /></svg>
                            Verified
                        </span>
                    @endif
                </div>
                <h1 class="mt-2 text-3xl font-bold text-white sm:text-4xl">{{ $business->name }}</h1>
                <div class="mt-2 flex flex-wrap items-center gap-3 text-sm text-white/80">
                    @if($business->county)
                        <span class="inline-flex items-center gap-1">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            {{ $business->county->name }}
                        </span>
                    @endif
                    @if($business->category)
                        <span class="rounded-full bg-white/20 px-2.5 py-0.5 text-xs">{{ $business->category->name }}</span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Content -->
    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-3">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    @if($business->description)
                        <div>
                            <h2 class="text-xl font-semibold text-slate-900">About</h2>
                            <p class="mt-3 text-slate-600 leading-relaxed">{{ $business->description }}</p>
                        </div>
                    @endif

                    @if($business->content)
                        <div class="prose prose-slate max-w-none">
                            {!! $business->content !!}
                        </div>
                    @endif

                    <!-- Gallery -->
                    @if($business->gallery_urls && count($business->gallery_urls))
                        <div>
                            <h2 class="text-xl font-semibold text-slate-900">Gallery</h2>
                            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                                @foreach($business->gallery_urls as $imageUrl)
                                    <div class="aspect-[4/3] overflow-hidden rounded-lg bg-slate-200">
                                        <img src="{{ $imageUrl }}" alt="" class="h-full w-full object-cover">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Reviews -->
                    <div>
                        <h2 class="text-xl font-semibold text-slate-900">Reviews</h2>
                        @if($business->reviews->count())
                            <div class="mt-4 space-y-4">
                                @foreach($business->reviews as $review)
                                    <div class="rounded-lg border border-slate-200 p-4">
                                        <div class="flex items-center justify-between">
                                            <span class="font-medium text-slate-800">{{ $review->reviewer_name ?? 'Anonymous' }}</span>
                                            <div class="flex items-center gap-1 text-amber-400">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg class="h-4 w-4 {{ $i <= $review->rating ? 'fill-current' : 'text-slate-300' }}" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                                @endfor
                                            </div>
                                        </div>
                                        @if($review->comment)
                                            <p class="mt-2 text-sm text-slate-600">{{ $review->comment }}</p>
                                        @endif
                                        <p class="mt-2 text-xs text-slate-400">{{ $review->created_at->format('M d, Y') }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="mt-4 text-sm text-slate-500">No reviews yet.</p>
                        @endif
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="space-y-6">
                    <!-- Contact Info -->
                    <div class="rounded-xl border border-slate-200 bg-white p-6">
                        <h3 class="text-lg font-semibold text-slate-900">Contact Information</h3>
                        <dl class="mt-4 space-y-3 text-sm">
                            @if($business->address)
                                <div class="flex gap-3">
                                    <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    <span class="text-slate-600">{{ $business->address }}</span>
                                </div>
                            @endif
                            @if($business->phone)
                                <div class="flex gap-3">
                                    <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                                    <a href="tel:{{ $business->phone }}" class="text-teal-600 hover:text-teal-700">{{ $business->phone }}</a>
                                </div>
                            @endif
                            @if($business->email)
                                <div class="flex gap-3">
                                    <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                                    <a href="mailto:{{ $business->email }}" class="text-teal-600 hover:text-teal-700">{{ $business->email }}</a>
                                </div>
                            @endif
                            @if($business->website)
                                <div class="flex gap-3">
                                    <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" /></svg>
                                    <a href="{{ $business->website }}" target="_blank" rel="noopener" class="text-teal-600 hover:text-teal-700">Visit Website</a>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <!-- Opening Hours -->
                    @if($business->opening_hours && count($business->opening_hours))
                        <div class="rounded-xl border border-slate-200 bg-white p-6">
                            <h3 class="text-lg font-semibold text-slate-900">Opening Hours</h3>
                            <dl class="mt-4 space-y-2 text-sm">
                                @foreach($business->opening_hours as $day => $hours)
                                    <div class="flex justify-between">
                                        <dt class="font-medium text-slate-700 capitalize">{{ $day }}</dt>
                                        <dd class="text-slate-600">{{ $hours }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    @endif

                    <!-- Business Details -->
                    <div class="rounded-xl border border-slate-200 bg-white p-6">
                        <h3 class="text-lg font-semibold text-slate-900">Business Details</h3>
                        <dl class="mt-4 space-y-2 text-sm">
                            @if($business->size)
                                <div class="flex justify-between">
                                    <dt class="text-slate-500">Size</dt>
                                    <dd class="font-medium text-slate-700 capitalize">{{ $business->size }}</dd>
                                </div>
                            @endif
                            @if($business->registration_number)
                                <div class="flex justify-between">
                                    <dt class="text-slate-500">Reg. No.</dt>
                                    <dd class="font-medium text-slate-700">{{ $business->registration_number }}</dd>
                                </div>
                            @endif
                            <div class="flex justify-between">
                                <dt class="text-slate-500">Views</dt>
                                <dd class="font-medium text-slate-700">{{ number_format($business->views_count ?? 0) }}</dd>
                            </div>
                        </dl>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- Related Businesses -->
    @if($related->count())
        <section class="border-t border-slate-200 bg-slate-50 py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-slate-900">Related Businesses</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($related as $item)
                        <x-cards.business-card :business="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
