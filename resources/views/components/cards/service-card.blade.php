@props(['service'])

@php
    $typeLabels = [
        'county_government' => 'County Government',
        'healthcare' => 'Healthcare',
        'emergency' => 'Emergency',
    ];
    $typeColors = [
        'county_government' => 'bg-blue-50 text-blue-700',
        'healthcare' => 'bg-red-50 text-red-700',
        'emergency' => 'bg-orange-50 text-orange-700',
    ];
    $typeLabel = $typeLabels[$service->type] ?? ucfirst(str_replace('_', ' ', $service->type ?? ''));
    $typeColor = $typeColors[$service->type] ?? 'bg-slate-50 text-slate-700';
@endphp

<a href="{{ route('services.show', $service->slug) }}" class="group block overflow-hidden rounded-xl bg-white shadow-sm transition hover:shadow-md">
    <div class="p-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex-1">
                @if($service->type)
                    <span class="inline-block rounded-full {{ $typeColor }} px-2.5 py-0.5 text-xs font-semibold">{{ $typeLabel }}</span>
                @endif
                <h3 class="mt-2 text-lg font-semibold text-slate-800 group-hover:text-teal-600">{{ $service->name }}</h3>
            </div>
            <div class="shrink-0 rounded-lg bg-teal-50 p-2 text-teal-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" /></svg>
            </div>
        </div>
        @if($service->department)
            <p class="mt-1 text-sm font-medium text-slate-500">{{ $service->department }}</p>
        @endif
        @if($service->description)
            <p class="mt-2 line-clamp-2 text-sm text-slate-600">{{ $service->description }}</p>
        @endif
        <div class="mt-3 flex flex-wrap items-center gap-2 text-sm text-slate-500">
            @if($service->county)
                <span class="inline-flex items-center gap-1">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    {{ $service->county->name }}
                </span>
            @endif
            @if($service->category)
                <span class="rounded-full bg-teal-50 px-2 py-0.5 text-xs font-medium text-teal-700">{{ $service->category->name }}</span>
            @endif
        </div>
    </div>
</a>
