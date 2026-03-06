<x-layouts.app title="Attractions in Coastal Kenya" metaDescription="Explore top attractions across Kenya's six coastal counties. Discover beaches, historical sites, national parks, marine reserves, and cultural landmarks in Mombasa, Kwale, Kilifi, Tana River, Lamu, and Taita Taveta.">
    {{-- Hero Section --}}
    <section class="bg-gradient-to-br from-teal-700 to-teal-900 py-16 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="mb-4 text-sm text-teal-200">
                <a href="{{ url('/') }}" class="hover:text-white">Home</a>
                <span class="mx-2">/</span>
                <span class="text-white">Attractions</span>
            </nav>
            <h1 class="text-4xl font-bold tracking-tight">Attractions</h1>
            <p class="mt-2 max-w-2xl text-lg text-teal-100">Discover the most captivating destinations across Kenya's coastal counties.</p>
        </div>
    </section>

    {{-- Filter Bar --}}
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('attractions.index') }}" class="flex flex-wrap items-center gap-3">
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

                @if(request()->anyFilled(['county', 'category']))
                    <a href="{{ route('attractions.index') }}" class="text-sm text-teal-600 hover:text-teal-700">Clear filters</a>
                @endif
            </form>
        </div>
    </section>

    {{-- Listings Grid --}}
    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if($attractions->count())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($attractions as $attraction)
                        <x-cards.attraction-card :attraction="$attraction" />
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $attractions->links() }}
                </div>
            @else
                <div class="py-16 text-center">
                    <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                    <h3 class="mt-4 text-lg font-semibold text-slate-800">No attractions found</h3>
                    <p class="mt-1 text-slate-500">Try adjusting your filters or check back later.</p>
                    <a href="{{ route('attractions.index') }}" class="mt-4 inline-block text-sm font-medium text-teal-600 hover:text-teal-700">Clear all filters</a>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
