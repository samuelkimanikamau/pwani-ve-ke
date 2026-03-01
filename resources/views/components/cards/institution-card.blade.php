@props(['institution'])

@php
    $typeBadges = [
        'school' => 'bg-blue-50 text-blue-700',
        'hospital' => 'bg-red-50 text-red-700',
        'university' => 'bg-purple-50 text-purple-700',
        'tvet' => 'bg-amber-50 text-amber-700',
    ];
    $typeLabels = [
        'school' => 'School',
        'hospital' => 'Hospital',
        'university' => 'University',
        'tvet' => 'TVET',
    ];
    $badgeClass = $typeBadges[$institution->type] ?? 'bg-slate-50 text-slate-700';
    $typeLabel = $typeLabels[$institution->type] ?? ucfirst($institution->type ?? '');
@endphp

<a href="{{ route('institutions.show', $institution->slug) }}" class="group block overflow-hidden rounded-xl bg-white shadow-sm transition hover:shadow-md">
    <div class="relative aspect-[4/3] overflow-hidden bg-slate-200">
        @if($institution->image_url)
            <img src="{{ $institution->image_url }}" alt="{{ $institution->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center text-slate-400">
                <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" /></svg>
            </div>
        @endif
        @if($institution->type)
            <span class="absolute top-2 left-2 rounded-full {{ $badgeClass }} px-2 py-0.5 text-xs font-semibold">{{ $typeLabel }}</span>
        @endif
    </div>
    <div class="p-4">
        <div class="flex items-center gap-2">
            <h3 class="text-lg font-semibold text-slate-800 group-hover:text-teal-600">{{ $institution->name }}</h3>
            @if($institution->is_verified)
                <svg class="h-5 w-5 shrink-0 text-teal-500" viewBox="0 0 20 20" fill="currentColor" title="Verified">
                    <path fill-rule="evenodd" d="M16.403 12.652a3 3 0 010-5.304 3 3 0 00-1.39-3.456 3 3 0 00-3.753-.745 3 3 0 00-4.52 0 3 3 0 00-3.752.745 3 3 0 00-1.391 3.456 3 3 0 010 5.304 3 3 0 001.39 3.456 3 3 0 003.753.745 3 3 0 004.52 0 3 3 0 003.752-.745 3 3 0 001.391-3.456zm-4.097-5.346a.75.75 0 00-1.06-.054l-3.5 3.25a.75.75 0 00-.022 1.082l1.75 1.75a.75.75 0 001.06 0l3.5-3.5a.75.75 0 00-1.06-1.06L10.06 11.31l-.97-.97 3.216-2.988a.75.75 0 00.054-1.06z" clip-rule="evenodd" />
                </svg>
            @endif
        </div>
        <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-slate-500">
            @if($institution->county)
                <span class="inline-flex items-center gap-1">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    {{ $institution->county->name }}
                </span>
            @endif
            @if($institution->category)
                <span class="rounded-full bg-teal-50 px-2 py-0.5 text-xs font-medium text-teal-700">{{ $institution->category->name }}</span>
            @endif
        </div>
        @if($institution->description)
            <p class="mt-2 line-clamp-2 text-sm text-slate-600">{{ $institution->description }}</p>
        @endif
    </div>
</a>
