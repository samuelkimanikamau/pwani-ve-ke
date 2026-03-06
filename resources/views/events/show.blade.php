@php
$seoJsonLd = json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'Event',
    'name' => $event->name,
    'description' => Str::limit($event->description ?? '', 200),
    'url' => route('events.show', $event),
    'image' => $event->image_url,
    'startDate' => $event->starts_at?->toIso8601String(),
    'endDate' => $event->ends_at?->toIso8601String(),
    'location' => ['@type' => 'Place', 'name' => $event->venue ?? ($event->county?->name ?? 'Coastal Kenya'), 'address' => $event->county ? ['@type' => 'PostalAddress', 'addressRegion' => $event->county->name, 'addressCountry' => 'KE'] : null],
    'isAccessibleForFree' => (bool) $event->is_free,
    'eventStatus' => 'https://schema.org/EventScheduled',
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<x-layouts.app
    :title="$event->name . ($event->county ? ' - ' . $event->county->name : '')"
    :metaDescription="Str::limit($event->description ?? $event->content, 160)"
    :ogImage="$event->image_url"
    ogType="event"
    :jsonLd="$seoJsonLd"
>
    {{-- Breadcrumbs --}}
    <div class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8">
            <nav class="text-sm text-slate-500">
                <a href="{{ url('/') }}" class="hover:text-teal-600">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('events.index') }}" class="hover:text-teal-600">Events</a>
                <span class="mx-2">/</span>
                <span class="text-slate-800">{{ $event->name }}</span>
            </nav>
        </div>
    </div>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-3 lg:gap-10">
                {{-- Main Content --}}
                <div class="lg:col-span-2">
                    {{-- Featured Image --}}
                    <div class="aspect-[16/9] overflow-hidden rounded-xl bg-slate-200">
                        @if($event->image_url)
                            <img src="{{ $event->image_url }}" alt="{{ $event->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center text-slate-400">
                                <svg class="h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                            </div>
                        @endif
                    </div>

                    {{-- Title & Meta --}}
                    <div class="mt-6">
                        <div class="flex flex-wrap items-start gap-3">
                            {{-- Date Badge --}}
                            @if($event->starts_at)
                                <div class="flex flex-col items-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-center shadow-sm">
                                    <span class="text-xs font-semibold uppercase text-teal-600">{{ $event->starts_at->format('M') }}</span>
                                    <span class="text-2xl font-bold leading-tight text-slate-800">{{ $event->starts_at->format('d') }}</span>
                                    <span class="text-xs text-slate-500">{{ $event->starts_at->format('Y') }}</span>
                                </div>
                            @endif
                            <div class="flex-1">
                                <h1 class="text-3xl font-bold text-slate-800">{{ $event->name }}</h1>
                                <div class="mt-2 flex flex-wrap items-center gap-3">
                                    @if($event->is_free)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-700">Free Event</span>
                                    @elseif($event->ticket_price)
                                        <span class="rounded-full bg-teal-50 px-3 py-1 text-sm font-semibold text-teal-700">KES {{ number_format($event->ticket_price) }}</span>
                                    @endif
                                    @if($event->county)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                            {{ $event->county->name }}
                                        </span>
                                    @endif
                                    @if($event->category)
                                        <span class="rounded-full bg-teal-50 px-3 py-1 text-sm font-medium text-teal-700">{{ $event->category->name }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Description --}}
                    @if($event->description)
                        <p class="mt-6 text-lg text-slate-600">{{ $event->description }}</p>
                    @endif

                    {{-- Content --}}
                    @if($event->content)
                        <div class="prose prose-slate mt-6 max-w-none">
                            {!! $event->content !!}
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="mt-8 lg:mt-0">
                    <div class="sticky top-6 space-y-6">
                        {{-- Event Details --}}
                        <div class="rounded-xl bg-white p-6 shadow-sm">
                            <h3 class="text-lg font-semibold text-slate-800">Event Details</h3>
                            <dl class="mt-4 space-y-4">
                                @if($event->starts_at)
                                    <div>
                                        <dt class="text-sm font-medium text-slate-500">Date & Time</dt>
                                        <dd class="mt-1 text-sm text-slate-700">
                                            <div>{{ $event->starts_at->format('l, F j, Y') }}</div>
                                            <div>{{ $event->starts_at->format('g:i A') }}
                                                @if($event->ends_at)
                                                    - {{ $event->ends_at->format('g:i A') }}
                                                @endif
                                            </div>
                                        </dd>
                                    </div>
                                @endif

                                @if($event->venue)
                                    <div>
                                        <dt class="text-sm font-medium text-slate-500">Venue</dt>
                                        <dd class="mt-1 text-sm text-slate-700">{{ $event->venue }}</dd>
                                    </div>
                                @endif

                                @if($event->address)
                                    <div>
                                        <dt class="text-sm font-medium text-slate-500">Address</dt>
                                        <dd class="mt-1 text-sm text-slate-700">{{ $event->address }}</dd>
                                    </div>
                                @endif

                                <div>
                                    <dt class="text-sm font-medium text-slate-500">Admission</dt>
                                    <dd class="mt-1">
                                        @if($event->is_free)
                                            <span class="text-sm font-semibold text-green-600">Free</span>
                                        @elseif($event->ticket_price)
                                            <span class="text-lg font-bold text-teal-600">KES {{ number_format($event->ticket_price) }}</span>
                                        @else
                                            <span class="text-sm text-slate-500">Contact organizer</span>
                                        @endif
                                    </dd>
                                </div>

                                @if($event->ticket_url)
                                    <div>
                                        <a href="{{ $event->ticket_url }}" target="_blank" rel="noopener noreferrer" class="block w-full rounded-lg bg-teal-600 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-teal-700">
                                            Get Tickets
                                        </a>
                                    </div>
                                @endif

                                @if($event->is_recurring)
                                    <div>
                                        <dt class="text-sm font-medium text-slate-500">Recurring Event</dt>
                                        <dd class="mt-1 text-sm text-slate-700">{{ $event->recurrence_rule ?? 'Yes' }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>

                        {{-- Organizer --}}
                        @if($event->organizer || $event->organizer_phone || $event->organizer_email)
                            <div class="rounded-xl bg-white p-6 shadow-sm">
                                <h3 class="text-lg font-semibold text-slate-800">Organizer</h3>
                                <dl class="mt-4 space-y-4">
                                    @if($event->organizer)
                                        <div>
                                            <dt class="text-sm font-medium text-slate-500">Name</dt>
                                            <dd class="mt-1 text-sm font-medium text-slate-700">{{ $event->organizer }}</dd>
                                        </div>
                                    @endif

                                    @if($event->organizer_phone)
                                        <div>
                                            <dt class="text-sm font-medium text-slate-500">Phone</dt>
                                            <dd class="mt-1"><a href="tel:{{ $event->organizer_phone }}" class="text-sm text-teal-600 hover:text-teal-700">{{ $event->organizer_phone }}</a></dd>
                                        </div>
                                    @endif

                                    @if($event->organizer_email)
                                        <div>
                                            <dt class="text-sm font-medium text-slate-500">Email</dt>
                                            <dd class="mt-1"><a href="mailto:{{ $event->organizer_email }}" class="text-sm text-teal-600 hover:text-teal-700">{{ $event->organizer_email }}</a></dd>
                                        </div>
                                    @endif
                                </dl>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Related Events --}}
    @if($related->count())
        <section class="border-t border-slate-200 bg-slate-50 py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-slate-800">Related Events</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($related as $item)
                        <x-cards.event-card :event="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
