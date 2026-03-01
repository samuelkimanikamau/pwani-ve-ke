@props(['business'])

<a href="{{ route('businesses.show', $business->slug) }}" class="group block overflow-hidden rounded-xl bg-white shadow-sm transition hover:shadow-md">
    <div class="relative aspect-[4/3] overflow-hidden bg-slate-200">
        @if($business->image_url)
            <img src="{{ $business->image_url }}" alt="{{ $business->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center text-slate-400">
                <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
            </div>
        @endif
        @if($business->listing_tier && $business->listing_tier !== 'basic')
            <span class="absolute top-2 left-2 rounded-full bg-amber-500 px-2 py-0.5 text-xs font-semibold text-white capitalize">{{ $business->listing_tier }}</span>
        @endif
    </div>
    <div class="p-4">
        <div class="flex items-center gap-2">
            <h3 class="text-lg font-semibold text-slate-800 group-hover:text-teal-600">{{ $business->name }}</h3>
            @if($business->is_verified)
                <svg class="h-5 w-5 shrink-0 text-teal-500" viewBox="0 0 20 20" fill="currentColor" title="Verified">
                    <path fill-rule="evenodd" d="M16.403 12.652a3 3 0 010-5.304 3 3 0 00-1.39-3.456 3 3 0 00-3.753-.745 3 3 0 00-4.52 0 3 3 0 00-3.752.745 3 3 0 00-1.391 3.456 3 3 0 010 5.304 3 3 0 001.39 3.456 3 3 0 003.753.745 3 3 0 004.52 0 3 3 0 003.752-.745 3 3 0 001.391-3.456zm-4.097-5.346a.75.75 0 00-1.06-.054l-3.5 3.25a.75.75 0 00-.022 1.082l1.75 1.75a.75.75 0 001.06 0l3.5-3.5a.75.75 0 00-1.06-1.06L10.06 11.31l-.97-.97 3.216-2.988a.75.75 0 00.054-1.06z" clip-rule="evenodd" />
                </svg>
            @endif
        </div>
        <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-slate-500">
            @if($business->county)
                <span class="inline-flex items-center gap-1">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    {{ $business->county->name }}
                </span>
            @endif
            @if($business->category)
                <span class="rounded-full bg-teal-50 px-2 py-0.5 text-xs font-medium text-teal-700">{{ $business->category->name }}</span>
            @endif
        </div>
        @if($business->description)
            <p class="mt-2 line-clamp-2 text-sm text-slate-600">{{ $business->description }}</p>
        @endif
    </div>
</a>
