@props(['county'])

<a href="{{ route('counties.show', $county) }}" class="group block bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 ring-1 ring-slate-200/60">
    <div class="relative h-48 overflow-hidden">
        @if($county->image_url)
            <img src="{{ $county->image_url }}" alt="{{ $county->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
            <div class="w-full h-full bg-gradient-to-br from-teal-500 to-teal-700 flex items-center justify-center">
                <span class="text-white/80 text-4xl font-bold">{{ substr($county->name, 0, 1) }}</span>
            </div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
        <h3 class="absolute bottom-3 left-4 text-white text-xl font-bold">{{ $county->name }}</h3>
    </div>
    <div class="p-4">
        @if($county->capital)
            <p class="text-sm text-slate-500 mb-2">Capital: {{ $county->capital }}</p>
        @endif
        @if($county->description)
            <p class="text-sm text-slate-600 line-clamp-2">{{ Str::limit($county->description, 100) }}</p>
        @endif
        @if(isset($county->attractions_count) || isset($county->businesses_count))
            <div class="mt-3 flex flex-wrap gap-3 text-xs text-slate-500">
                @if(isset($county->attractions_count))
                    <span>{{ $county->attractions_count }} {{ Str::plural('attraction', $county->attractions_count) }}</span>
                @endif
                @if(isset($county->businesses_count))
                    <span>{{ $county->businesses_count }} {{ Str::plural('business', $county->businesses_count) }}</span>
                @endif
                @if(isset($county->accommodations_count))
                    <span>{{ $county->accommodations_count }} {{ Str::plural('stay', $county->accommodations_count) }}</span>
                @endif
                @if(isset($county->events_count))
                    <span>{{ $county->events_count }} {{ Str::plural('event', $county->events_count) }}</span>
                @endif
            </div>
        @endif
    </div>
</a>
