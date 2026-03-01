@props(['attraction'])

<a href="{{ route('attractions.show', $attraction->slug) }}" class="group block overflow-hidden rounded-xl bg-white shadow-sm transition hover:shadow-md">
    <div class="aspect-[4/3] overflow-hidden bg-slate-200">
        @if($attraction->image_url)
            <img src="{{ $attraction->image_url }}" alt="{{ $attraction->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center text-slate-400">
                <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z" /></svg>
            </div>
        @endif
    </div>
    <div class="p-4">
        <h3 class="text-lg font-semibold text-slate-800 group-hover:text-teal-600">{{ $attraction->name }}</h3>
        <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-slate-500">
            @if($attraction->county)
                <span class="inline-flex items-center gap-1">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    {{ $attraction->county->name }}
                </span>
            @endif
            @if($attraction->category)
                <span class="rounded-full bg-teal-50 px-2 py-0.5 text-xs font-medium text-teal-700">{{ $attraction->category->name }}</span>
            @endif
        </div>
        @if($attraction->description)
            <p class="mt-2 line-clamp-2 text-sm text-slate-600">{{ $attraction->description }}</p>
        @endif
        @if($attraction->entry_fee)
            <p class="mt-2 text-sm font-medium text-teal-600">{{ $attraction->entry_fee_currency ?? 'KES' }} {{ number_format($attraction->entry_fee) }}</p>
        @endif
    </div>
</a>
