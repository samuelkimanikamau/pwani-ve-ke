<x-layouts.app title="Search" metaDescription="Search for attractions, accommodations, businesses, and articles across Kenya's coastal region." robots="noindex, follow">
    <x-hero title="Search" subtitle="Find attractions, businesses, accommodations, and articles across the Pwani region">
        <div class="mt-6 max-w-xl">
            <form action="{{ route('search') }}" method="GET" class="flex rounded-xl bg-white/95 backdrop-blur-sm shadow-lg overflow-hidden">
                <input type="text" name="q" value="{{ $query }}" placeholder="Search for anything..." autofocus
                    class="flex-1 px-5 py-3.5 text-slate-700 placeholder-slate-400 border-0 focus:ring-0 focus:outline-none bg-transparent">
                <button type="submit" class="px-6 bg-teal-600 hover:bg-teal-700 text-white font-semibold transition-colors flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Search
                </button>
            </form>
        </div>
    </x-hero>

    <x-breadcrumbs :items="[['label' => 'Search']]" />

    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if($query)
                <p class="mb-8 text-slate-600">
                    {{ $results->count() }} {{ Str::plural('result', $results->count()) }} for
                    <span class="font-semibold text-slate-900">"{{ $query }}"</span>
                </p>

                @if($results->isNotEmpty())
                    <div class="space-y-4">
                        @foreach($results as $result)
                            @php
                                $item = $result['item'];
                                $type = $result['type'];
                            @endphp
                            <a href="{{ match($type) {
                                'attraction' => route('attractions.show', $item->slug),
                                'business' => route('businesses.show', $item->slug),
                                'accommodation' => route('accommodations.show', $item->slug),
                                'article' => route('articles.show', $item->slug),
                            } }}" class="block bg-white rounded-xl p-5 shadow-sm hover:shadow-md transition ring-1 ring-slate-200/60 group">
                                <div class="flex items-start gap-4">
                                    @if($item->image_url)
                                        <img src="{{ $item->image_url }}" alt="" class="w-20 h-20 rounded-lg object-cover shrink-0">
                                    @else
                                        <div class="w-20 h-20 rounded-lg bg-slate-100 flex items-center justify-center shrink-0">
                                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/></svg>
                                        </div>
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium
                                                {{ match($type) {
                                                    'attraction' => 'bg-amber-50 text-amber-700',
                                                    'business' => 'bg-blue-50 text-blue-700',
                                                    'accommodation' => 'bg-purple-50 text-purple-700',
                                                    'article' => 'bg-green-50 text-green-700',
                                                } }}">
                                                {{ ucfirst($type) }}
                                            </span>
                                            @if($item->county)
                                                <span class="text-xs text-slate-500">{{ $item->county->name }}</span>
                                            @endif
                                        </div>
                                        <h3 class="font-semibold text-slate-900 group-hover:text-teal-700 transition-colors">
                                            {{ $type === 'article' ? $item->title : $item->name }}
                                        </h3>
                                        <p class="mt-1 text-sm text-slate-600 line-clamp-2">
                                            {{ $type === 'article' ? $item->excerpt : Str::limit($item->description, 150) }}
                                        </p>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <x-empty-state title="No results found" message="Try different search terms or browse our categories." icon="search">
                        <div class="mt-6 flex flex-wrap justify-center gap-3">
                            <a href="{{ route('attractions.index') }}" class="rounded-lg bg-teal-50 text-teal-700 px-4 py-2 text-sm font-medium hover:bg-teal-100 transition">Attractions</a>
                            <a href="{{ route('accommodations.index') }}" class="rounded-lg bg-teal-50 text-teal-700 px-4 py-2 text-sm font-medium hover:bg-teal-100 transition">Accommodations</a>
                            <a href="{{ route('events.index') }}" class="rounded-lg bg-teal-50 text-teal-700 px-4 py-2 text-sm font-medium hover:bg-teal-100 transition">Events</a>
                            <a href="{{ route('businesses.index') }}" class="rounded-lg bg-teal-50 text-teal-700 px-4 py-2 text-sm font-medium hover:bg-teal-100 transition">Businesses</a>
                        </div>
                    </x-empty-state>
                @endif
            @else
                <x-empty-state title="Search Discover Pwani" message="Enter a search term above to find attractions, businesses, accommodations, and articles across the coastal region." icon="search" />
            @endif
        </div>
    </section>
</x-layouts.app>
