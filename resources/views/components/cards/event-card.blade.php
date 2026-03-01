@props(['event'])

<a href="{{ route('events.show', $event->slug) }}" class="group block overflow-hidden rounded-xl bg-white shadow-sm transition hover:shadow-md">
    <div class="relative aspect-[4/3] overflow-hidden bg-slate-200">
        @if($event->image_url)
            <img src="{{ $event->image_url }}" alt="{{ $event->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center text-slate-400">
                <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
            </div>
        @endif
        {{-- Date badge --}}
        @if($event->starts_at)
            <div class="absolute top-3 left-3 flex flex-col items-center rounded-lg bg-white/95 px-3 py-1.5 text-center shadow-sm backdrop-blur-sm">
                <span class="text-xs font-semibold uppercase text-teal-600">{{ $event->starts_at->format('M') }}</span>
                <span class="text-xl font-bold leading-tight text-slate-800">{{ $event->starts_at->format('d') }}</span>
            </div>
        @endif
        {{-- Free badge --}}
        @if($event->is_free)
            <div class="absolute top-3 right-3 rounded-full bg-green-500 px-2.5 py-0.5 text-xs font-semibold text-white">
                Free
            </div>
        @endif
    </div>
    <div class="p-4">
        <h3 class="text-lg font-semibold text-slate-800 group-hover:text-teal-600">{{ $event->name }}</h3>
        <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-slate-500">
            @if($event->starts_at)
                <span class="inline-flex items-center gap-1">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    {{ $event->starts_at->format('D, M j, Y \a\t g:i A') }}
                </span>
            @endif
        </div>
        <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-slate-500">
            @if($event->venue)
                <span class="inline-flex items-center gap-1">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    {{ $event->venue }}
                </span>
            @endif
            @if($event->county)
                <span>{{ $event->county->name }}</span>
            @endif
        </div>
        @if(!$event->is_free && $event->ticket_price)
            <p class="mt-2 text-sm font-medium text-teal-600">KES {{ number_format($event->ticket_price) }}</p>
        @endif
    </div>
</a>
