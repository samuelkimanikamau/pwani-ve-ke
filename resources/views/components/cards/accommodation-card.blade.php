@props(['accommodation'])

<a href="{{ route('accommodations.show', $accommodation->slug) }}" class="group block overflow-hidden rounded-xl bg-white shadow-sm transition hover:shadow-md">
    <div class="relative aspect-[4/3] overflow-hidden bg-slate-200">
        @if($accommodation->image_url)
            <img src="{{ $accommodation->image_url }}" alt="{{ $accommodation->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center text-slate-400">
                <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 7.5h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" /></svg>
            </div>
        @endif
        @if($accommodation->star_rating)
            <div class="absolute top-2 right-2 rounded-lg bg-white/90 px-2 py-1 text-xs font-semibold text-amber-500 backdrop-blur-sm">
                @for($i = 0; $i < $accommodation->star_rating; $i++)
                    &#9733;
                @endfor
            </div>
        @endif
    </div>
    <div class="p-4">
        <h3 class="text-lg font-semibold text-slate-800 group-hover:text-teal-600">{{ $accommodation->name }}</h3>
        <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-slate-500">
            @if($accommodation->county)
                <span class="inline-flex items-center gap-1">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    {{ $accommodation->county->name }}
                </span>
            @endif
            @if($accommodation->category)
                <span class="rounded-full bg-teal-50 px-2 py-0.5 text-xs font-medium text-teal-700">{{ $accommodation->category->name }}</span>
            @endif
        </div>
        @if($accommodation->description)
            <p class="mt-2 line-clamp-2 text-sm text-slate-600">{{ $accommodation->description }}</p>
        @endif
        @if($accommodation->price_from)
            <p class="mt-2 text-sm font-medium text-teal-600">
                From {{ $accommodation->price_currency ?? 'KES' }} {{ number_format($accommodation->price_from) }}
                @if($accommodation->price_to)
                    - {{ number_format($accommodation->price_to) }}
                @endif
                <span class="font-normal text-slate-400">/ night</span>
            </p>
        @endif
    </div>
</a>
