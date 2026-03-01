@props([
    'county',
    'url' => null,
])

@php
    $tag = $url ? 'a' : 'span';
    $linkAttrs = $url ? 'href="' . $url . '"' : '';
@endphp

<{{ $tag }} {{ $linkAttrs }} {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-pwani-50 text-pwani-700 border border-pwani-200 hover:bg-pwani-100 transition-colors']) }}>
    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
    {{ $county }}
</{{ $tag }}>
