<x-layouts.app
    :title="$trip->title . ' - Discover Pwani Trip'"
    :metaDescription="$trip->description ?? 'A personalized trip itinerary for Kenya\'s coast, created with AI.'"
>
    {{-- Hero --}}
    <section class="bg-gradient-to-br from-teal-900 via-teal-800 to-emerald-700 py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm rounded-full px-4 py-1.5 mb-4">
                <svg class="w-4 h-4 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
                <span class="text-sm font-medium text-teal-100">AI-Generated Itinerary</span>
            </div>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white px-2">{{ $trip->title }}</h1>
            @if($trip->description)
                <p class="mt-3 text-base sm:text-lg text-teal-100 max-w-2xl mx-auto px-2">{{ $trip->description }}</p>
            @endif
        </div>
    </section>

    <section class="py-12 bg-slate-50">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            {{-- Summary --}}
            <div class="bg-white rounded-xl border border-slate-200 p-3 sm:p-4 mb-8 flex flex-wrap items-center gap-3 sm:gap-6">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="text-sm font-medium text-slate-700">{{ $trip->duration_days }} {{ $trip->duration_days === 1 ? 'Day' : 'Days' }}</span>
                </div>
                @if($trip->estimated_budget)
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-medium text-slate-700">Est. KES {{ number_format($trip->estimated_budget) }}</span>
                    </div>
                @endif
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span class="text-sm text-slate-500">{{ number_format($trip->views_count) }} views</span>
                </div>
            </div>

            {{-- Day-by-day --}}
            @php $itemsByDay = $trip->itemsByDay(); @endphp
            @if($itemsByDay->isNotEmpty())
                <div class="space-y-8">
                    @foreach($itemsByDay as $dayNumber => $items)
                        @php
                            $dayData = collect($trip->itinerary['days'] ?? [])->firstWhere('day_number', $dayNumber);
                        @endphp
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-teal-600 text-white rounded-full flex items-center justify-center font-bold text-sm">
                                    {{ $dayNumber }}
                                </div>
                                <h3 class="text-xl font-bold text-slate-900">{{ $dayData['title'] ?? 'Day ' . $dayNumber }}</h3>
                            </div>
                            <div class="ml-3 sm:ml-5 border-l-2 border-teal-200 pl-4 sm:pl-8 space-y-4">
                                @foreach($items as $item)
                                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-md transition-shadow">
                                        <div class="flex flex-col sm:flex-row">
                                            @if($item->image_url)
                                                <div class="sm:w-32 h-32 sm:h-auto shrink-0">
                                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover" loading="lazy">
                                                </div>
                                            @endif
                                            <div class="flex-1 p-4">
                                                <div class="flex items-start justify-between gap-2">
                                                    <div>
                                                        @if($item->time_slot)
                                                            <span class="text-xs font-medium text-teal-600 bg-teal-50 px-2 py-0.5 rounded-full">{{ $item->time_slot }}</span>
                                                        @endif
                                                        <h4 class="font-semibold text-slate-900 mt-1">
                                                            @if($item->detail_url)
                                                                <a href="{{ $item->detail_url }}" class="hover:text-teal-600 transition-colors">{{ $item->title }}</a>
                                                            @else
                                                                {{ $item->title }}
                                                            @endif
                                                        </h4>
                                                        @if($item->county_name)
                                                            <p class="text-xs text-slate-500 mt-0.5">{{ $item->county_name }}</p>
                                                        @endif
                                                    </div>
                                                    <div class="text-right shrink-0">
                                                        @if($item->estimated_cost)
                                                            <span class="text-sm font-semibold text-slate-700">KES {{ number_format($item->estimated_cost) }}</span>
                                                        @endif
                                                        <span class="block text-xs text-slate-400 capitalize">{{ $item->type }}</span>
                                                    </div>
                                                </div>
                                                @if($item->notes)
                                                    <p class="text-sm text-slate-600 mt-2">{{ $item->notes }}</p>
                                                @endif
                                                <div class="mt-3 flex gap-2">
                                                    @if($item->booking_url)
                                                        <a href="{{ $item->booking_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-xs font-semibold bg-emerald-600 text-white px-3 py-1.5 rounded-lg hover:bg-emerald-700 transition-colors">
                                                            Book Now
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                        </a>
                                                    @endif
                                                    @if($item->detail_url)
                                                        <a href="{{ $item->detail_url }}" class="inline-flex items-center gap-1 text-xs font-medium text-teal-600 hover:text-teal-700 px-3 py-1.5 rounded-lg border border-teal-200 hover:bg-teal-50 transition-colors">
                                                            View Details
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @elseif($trip->itinerary)
                {{-- Fallback to raw itinerary data --}}
                <div class="space-y-8">
                    @foreach($trip->itinerary['days'] ?? [] as $day)
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-teal-600 text-white rounded-full flex items-center justify-center font-bold text-sm">
                                    {{ $day['day_number'] }}
                                </div>
                                <h3 class="text-xl font-bold text-slate-900">{{ $day['title'] ?? 'Day ' . $day['day_number'] }}</h3>
                            </div>
                            <div class="ml-3 sm:ml-5 border-l-2 border-teal-200 pl-4 sm:pl-8 space-y-3">
                                @foreach($day['items'] ?? [] as $item)
                                    <div class="bg-white rounded-xl border border-slate-200 p-4">
                                        <div class="flex items-start justify-between">
                                            <div>
                                                @if(! empty($item['time_slot']))
                                                    <span class="text-xs font-medium text-teal-600 bg-teal-50 px-2 py-0.5 rounded-full">{{ $item['time_slot'] }}</span>
                                                @endif
                                                <h4 class="font-semibold text-slate-900 mt-1">{{ $item['name'] ?? 'Activity' }}</h4>
                                            </div>
                                            @if(! empty($item['estimated_cost']))
                                                <span class="text-sm font-semibold text-slate-700">KES {{ number_format($item['estimated_cost']) }}</span>
                                            @endif
                                        </div>
                                        @if(! empty($item['notes']))
                                            <p class="text-sm text-slate-600 mt-2">{{ $item['notes'] }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 text-slate-500">
                    <p>This trip itinerary is still being generated.</p>
                </div>
            @endif

            {{-- CTA --}}
            <div class="mt-12 bg-gradient-to-r from-teal-600 to-emerald-600 rounded-2xl p-6 sm:p-8 text-center">
                <h3 class="text-2xl font-bold text-white">Plan Your Own Trip</h3>
                <p class="mt-2 text-teal-100">Create a personalized itinerary for your coastal Kenya adventure</p>
                <a href="{{ route('trip-planner') }}" class="mt-6 inline-flex items-center gap-2 bg-white text-teal-700 hover:bg-teal-50 font-semibold px-6 py-3 rounded-xl transition-colors shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
                    Start Planning
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
