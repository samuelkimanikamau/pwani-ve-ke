@php
$seoJsonLd = json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'GovernmentService',
    'name' => $service->name,
    'description' => Str::limit($service->description ?? '', 200),
    'url' => route('services.show', $service),
    'serviceType' => $service->type ?? 'Government Service',
    'areaServed' => $service->county ? ['@type' => 'Place', 'name' => $service->county->name . ' County'] : null,
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<x-layouts.app
    :title="$service->name . ($service->county ? ' - ' . $service->county->name : '')"
    :metaDescription="Str::limit($service->description ?? $service->content, 160)"
    :jsonLd="$seoJsonLd"
>
    @php
        $typeLabels = [
            'county_government' => 'County Government',
            'healthcare' => 'Healthcare',
            'emergency' => 'Emergency',
        ];
        $typeColors = [
            'county_government' => 'bg-blue-100 text-blue-800',
            'healthcare' => 'bg-red-100 text-red-800',
            'emergency' => 'bg-orange-100 text-orange-800',
        ];
        $typeLabel = $typeLabels[$service->type] ?? ucfirst(str_replace('_', ' ', $service->type ?? ''));
        $typeColor = $typeColors[$service->type] ?? 'bg-slate-100 text-slate-800';
    @endphp

    <!-- Header -->
    <section class="relative bg-pwani-900 py-12">
        <div class="absolute inset-0 bg-gradient-to-br from-pwani-900 to-pwani-950"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-2">
                @if($service->type)
                    <span class="rounded-full {{ $typeColor }} px-3 py-1 text-xs font-semibold">{{ $typeLabel }}</span>
                @endif
                @if($service->county)
                    <span class="inline-flex items-center gap-1 text-sm text-pwani-200">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        {{ $service->county->name }}
                    </span>
                @endif
            </div>
            <h1 class="mt-3 text-3xl font-bold text-white sm:text-4xl">{{ $service->name }}</h1>
            @if($service->department)
                <p class="mt-2 text-lg text-pwani-200">{{ $service->department }}</p>
            @endif
        </div>
    </section>

    <!-- Content -->
    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-3">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Description -->
                    @if($service->description)
                        <div>
                            <h2 class="text-xl font-semibold text-slate-900">Overview</h2>
                            <p class="mt-3 text-slate-600 leading-relaxed">{{ $service->description }}</p>
                        </div>
                    @endif

                    <!-- Requirements -->
                    @if($service->requirements && count($service->requirements))
                        <div>
                            <h2 class="text-xl font-semibold text-slate-900">Requirements</h2>
                            <ul class="mt-4 space-y-2">
                                @foreach($service->requirements as $requirement)
                                    <li class="flex items-start gap-3">
                                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        <span class="text-slate-600">{{ $requirement }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Fees -->
                    @if($service->fees && count($service->fees))
                        <div>
                            <h2 class="text-xl font-semibold text-slate-900">Fees</h2>
                            <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                                <table class="min-w-full divide-y divide-slate-200">
                                    <thead class="bg-slate-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Item</th>
                                            <th class="px-4 py-3 text-right text-sm font-semibold text-slate-700">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-200">
                                        @foreach($service->fees as $fee)
                                            <tr>
                                                <td class="px-4 py-3 text-sm text-slate-600">{{ $fee['name'] ?? $fee['item'] ?? '-' }}</td>
                                                <td class="px-4 py-3 text-right text-sm font-medium text-slate-800">{{ $fee['amount'] ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- Process -->
                    @if($service->process)
                        <div>
                            <h2 class="text-xl font-semibold text-slate-900">Process</h2>
                            <div class="mt-4 prose prose-slate max-w-none prose-headings:text-slate-900 prose-a:text-teal-600">
                                {!! $service->process !!}
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <aside class="space-y-6">
                    <!-- Contact & Links -->
                    <div class="rounded-xl border border-slate-200 bg-white p-6">
                        <h3 class="text-lg font-semibold text-slate-900">Contact & Links</h3>
                        <dl class="mt-4 space-y-3 text-sm">
                            @if($service->contact_phone)
                                <div class="flex gap-3">
                                    <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                                    <a href="tel:{{ $service->contact_phone }}" class="text-teal-600 hover:text-teal-700">{{ $service->contact_phone }}</a>
                                </div>
                            @endif
                            @if($service->contact_email)
                                <div class="flex gap-3">
                                    <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                                    <a href="mailto:{{ $service->contact_email }}" class="text-teal-600 hover:text-teal-700">{{ $service->contact_email }}</a>
                                </div>
                            @endif
                        </dl>

                        @if($service->url)
                            <a href="{{ $service->url }}" target="_blank" rel="noopener" class="mt-5 flex w-full items-center justify-center gap-2 rounded-lg bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-700">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" /></svg>
                                Visit Official Website
                            </a>
                        @endif
                    </div>

                    <!-- Category -->
                    @if($service->category)
                        <div class="rounded-xl border border-slate-200 bg-white p-6">
                            <h3 class="text-lg font-semibold text-slate-900">Category</h3>
                            <p class="mt-2 text-sm text-slate-600">{{ $service->category->name }}</p>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>

    <!-- Related Services -->
    @if($related->count())
        <section class="border-t border-slate-200 bg-slate-50 py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-slate-900">Related Services</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($related as $item)
                        <x-cards.service-card :service="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
