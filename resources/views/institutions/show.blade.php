@php
$seoJsonLd = json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'EducationalOrganization',
    'name' => $institution->name,
    'description' => Str::limit($institution->description ?? '', 200),
    'url' => route('institutions.show', $institution),
    'address' => $institution->county ? ['@type' => 'PostalAddress', 'addressRegion' => $institution->county->name, 'addressCountry' => 'KE'] : null,
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<x-layouts.app
    :title="$institution->name . ($institution->county ? ' - ' . $institution->county->name : '')"
    :metaDescription="Str::limit($institution->description ?? $institution->content, 160)"
    :ogImage="$institution->image_url ?? null"
    :jsonLd="$seoJsonLd"
>
    @php
        $typeBadges = [
            'school' => 'bg-blue-100 text-blue-800',
            'hospital' => 'bg-red-100 text-red-800',
            'university' => 'bg-purple-100 text-purple-800',
            'tvet' => 'bg-amber-100 text-amber-800',
        ];
        $typeLabels = [
            'school' => 'School',
            'hospital' => 'Hospital',
            'university' => 'University',
            'tvet' => 'TVET',
        ];
        $badgeClass = $typeBadges[$institution->type] ?? 'bg-slate-100 text-slate-800';
        $typeLabel = $typeLabels[$institution->type] ?? ucfirst($institution->type ?? '');
    @endphp

    <!-- Hero Image -->
    <section class="relative h-64 bg-slate-200 sm:h-80 lg:h-96">
        @if($institution->image_url)
            <img src="{{ $institution->image_url }}" alt="{{ $institution->name }}" class="h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-pwani-800 to-pwani-950"></div>
        @endif
        <div class="absolute bottom-0 left-0 right-0">
            <div class="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
                <div class="flex items-center gap-2">
                    @if($institution->type)
                        <span class="rounded-full {{ $badgeClass }} px-3 py-1 text-xs font-semibold">{{ $typeLabel }}</span>
                    @endif
                    @if($institution->is_verified)
                        <span class="inline-flex items-center gap-1 rounded-full bg-teal-500 px-3 py-1 text-xs font-semibold text-white">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.403 12.652a3 3 0 010-5.304 3 3 0 00-1.39-3.456 3 3 0 00-3.753-.745 3 3 0 00-4.52 0 3 3 0 00-3.752.745 3 3 0 00-1.391 3.456 3 3 0 010 5.304 3 3 0 001.39 3.456 3 3 0 003.753.745 3 3 0 004.52 0 3 3 0 003.752-.745 3 3 0 001.391-3.456zm-4.097-5.346a.75.75 0 00-1.06-.054l-3.5 3.25a.75.75 0 00-.022 1.082l1.75 1.75a.75.75 0 001.06 0l3.5-3.5a.75.75 0 00-1.06-1.06L10.06 11.31l-.97-.97 3.216-2.988a.75.75 0 00.054-1.06z" clip-rule="evenodd" /></svg>
                            Verified
                        </span>
                    @endif
                </div>
                <h1 class="mt-2 text-3xl font-bold text-white sm:text-4xl">{{ $institution->name }}</h1>
                <div class="mt-2 flex flex-wrap items-center gap-3 text-sm text-white/80">
                    @if($institution->county)
                        <span class="inline-flex items-center gap-1">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            {{ $institution->county->name }}
                        </span>
                    @endif
                    @if($institution->category)
                        <span class="rounded-full bg-white/20 px-2.5 py-0.5 text-xs">{{ $institution->category->name }}</span>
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
                    @if($institution->description)
                        <div>
                            <h2 class="text-xl font-semibold text-slate-900">About</h2>
                            <p class="mt-3 text-slate-600 leading-relaxed">{{ $institution->description }}</p>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <aside class="space-y-6">
                    <!-- Contact Info -->
                    <div class="rounded-xl border border-slate-200 bg-white p-6">
                        <h3 class="text-lg font-semibold text-slate-900">Contact Information</h3>
                        <dl class="mt-4 space-y-3 text-sm">
                            @if($institution->address)
                                <div class="flex gap-3">
                                    <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    <span class="text-slate-600">{{ $institution->address }}</span>
                                </div>
                            @endif
                            @if($institution->phone)
                                <div class="flex gap-3">
                                    <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                                    <a href="tel:{{ $institution->phone }}" class="text-teal-600 hover:text-teal-700">{{ $institution->phone }}</a>
                                </div>
                            @endif
                            @if($institution->email)
                                <div class="flex gap-3">
                                    <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                                    <a href="mailto:{{ $institution->email }}" class="text-teal-600 hover:text-teal-700">{{ $institution->email }}</a>
                                </div>
                            @endif
                            @if($institution->website)
                                <div class="flex gap-3">
                                    <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" /></svg>
                                    <a href="{{ $institution->website }}" target="_blank" rel="noopener" class="text-teal-600 hover:text-teal-700">Visit Website</a>
                                </div>
                            @endif
                        </dl>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- Related Institutions -->
    @if($related->count())
        <section class="border-t border-slate-200 bg-slate-50 py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-slate-900">Related Institutions</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($related as $item)
                        <x-cards.institution-card :institution="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
