@php
    $siteName = 'Discover Pwani';
    $title = $title ?? null;
    $metaDescription = $metaDescription ?? null;
    $ogImage = $ogImage ?? null;
    $ogType = $ogType ?? 'website';
    $canonical = $canonical ?? null;
    $robots = $robots ?? null;
    $jsonLd = $jsonLd ?? null;

    $pageTitle = $title ? $title . ' - ' . $siteName : $siteName . ' - Explore Kenya\'s Coastal Paradise';
    $defaultDescription = 'Explore Kenya\'s stunning coastal counties - Mombasa, Kilifi, Kwale, Tana River, Lamu, and Taita Taveta. Discover attractions, accommodations, events, and businesses.';
    $description = $metaDescription ?? $defaultDescription;
    $canonicalUrl = $canonical ?? url()->current();
    $ogImg = $ogImage ?? 'https://images.unsplash.com/photo-1590523741831-ab7e8b8f9c7f?w=1200&q=80';

    $orgSchemaJson = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $siteName,
        'url' => config('app.url'),
        'description' => $defaultDescription,
        'areaServed' => [
            '@type' => 'Place',
            'name' => 'Coastal Kenya',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- Primary Meta Tags --}}
        <title>{{ $pageTitle }}</title>
        <meta name="description" content="{{ Str::limit($description, 160) }}">
        @if($robots)
            <meta name="robots" content="{{ $robots }}">
        @endif
        <link rel="canonical" href="{{ $canonicalUrl }}">

        {{-- Open Graph / Facebook --}}
        <meta property="og:type" content="{{ $ogType }}">
        <meta property="og:url" content="{{ $canonicalUrl }}">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ Str::limit($description, 200) }}">
        <meta property="og:image" content="{{ $ogImg }}">
        <meta property="og:site_name" content="{{ $siteName }}">
        <meta property="og:locale" content="en_KE">

        {{-- Twitter --}}
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:url" content="{{ $canonicalUrl }}">
        <meta name="twitter:title" content="{{ $pageTitle }}">
        <meta name="twitter:description" content="{{ Str::limit($description, 200) }}">
        <meta name="twitter:image" content="{{ $ogImg }}">

        {{-- Geo Tags --}}
        <meta name="geo.region" content="KE">
        <meta name="geo.placename" content="Coastal Kenya">

        {{-- JSON-LD Structured Data --}}
        @if($jsonLd)
            <script type="application/ld+json">{!! is_array($jsonLd) ? json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : $jsonLd !!}</script>
        @endif

        {{-- Default Organization Schema --}}
        <script type="application/ld+json">{!! $orgSchemaJson !!}</script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-slate-50 font-sans text-slate-800 antialiased">
        <x-header />

        <main>
            {{ $slot }}
        </main>

        <x-footer />

        @livewireScripts
    </body>
</html>
