<x-layouts.app title="Events on Kenya's Coast" metaDescription="Discover upcoming events along Kenya's coast. Find cultural festivals, music events, sports tournaments, community gatherings, and entertainment across the Pwani region.">
    {{-- Hero Section --}}
    <section class="bg-gradient-to-br from-teal-700 to-teal-900 py-16 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="mb-4 text-sm text-teal-200">
                <a href="{{ url('/') }}" class="hover:text-white">Home</a>
                <span class="mx-2">/</span>
                <span class="text-white">Events</span>
            </nav>
            <h1 class="text-4xl font-bold tracking-tight">Upcoming Events</h1>
            <p class="mt-2 max-w-2xl text-lg text-teal-100">Explore festivals, cultural celebrations, and happenings across Kenya's coast.</p>
        </div>
    </section>

    {{-- Filter Bar --}}
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('events.index') }}" class="flex flex-wrap items-center gap-3">
                <select name="county" class="rounded-lg border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500" onchange="this.form.submit()">
                    <option value="">All Counties</option>
                    @foreach($counties as $county)
                        <option value="{{ $county->slug }}" @selected(request('county') === $county->slug)>{{ $county->name }}</option>
                    @endforeach
                </select>

                <select name="category" class="rounded-lg border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>

                <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="free" value="1" @checked(request('free')) onchange="this.form.submit()" class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                    Free events only
                </label>

                @if(request()->anyFilled(['county', 'category', 'free']))
                    <a href="{{ route('events.index') }}" class="text-sm text-teal-600 hover:text-teal-700">Clear filters</a>
                @endif
            </form>
        </div>
    </section>

    {{-- Listings Grid --}}
    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if($events->count())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($events as $event)
                        <x-cards.event-card :event="$event" />
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $events->links() }}
                </div>
            @else
                <div class="py-16 text-center">
                    <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                    <h3 class="mt-4 text-lg font-semibold text-slate-800">No upcoming events found</h3>
                    <p class="mt-1 text-slate-500">Try adjusting your filters or check back later.</p>
                    <a href="{{ route('events.index') }}" class="mt-4 inline-block text-sm font-medium text-teal-600 hover:text-teal-700">Clear all filters</a>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
