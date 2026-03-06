<x-layouts.app title="Business Directory - Coastal Kenya" metaDescription="Explore the business directory for Kenya's coastal region. Find restaurants, tour operators, shops, services, and verified local businesses across Mombasa, Kwale, Kilifi, and more.">
    <!-- Hero -->
    <section class="relative bg-pwani-900 py-16">
        <div class="absolute inset-0 bg-gradient-to-br from-pwani-900 to-pwani-950"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl font-bold text-white sm:text-4xl">Pwani Businesses</h1>
            <p class="mt-3 text-lg text-pwani-200">Discover businesses across Kenya's coastal counties</p>
        </div>
    </section>

    <!-- Filters -->
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4">
            <form method="GET" action="{{ route('businesses.index') }}" class="flex flex-wrap items-center gap-3">
                <select name="county" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500">
                    <option value="">All Counties</option>
                    @foreach($counties as $county)
                        <option value="{{ $county->slug }}" @selected(request('county') === $county->slug)>{{ $county->name }}</option>
                    @endforeach
                </select>
                <select name="category" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="verified" value="1" onchange="this.form.submit()" @checked(request('verified')) class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                    Verified only
                </label>
                @if(request()->hasAny(['county', 'category', 'verified']))
                    <a href="{{ route('businesses.index') }}" class="text-sm text-teal-600 hover:text-teal-700">Clear filters</a>
                @endif
            </form>
        </div>
    </section>

    <!-- Listings -->
    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if($businesses->count())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach($businesses as $business)
                        <x-cards.business-card :business="$business" />
                    @endforeach
                </div>
                <div class="mt-10">
                    {{ $businesses->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                    <h3 class="mt-4 text-lg font-medium text-slate-900">No businesses found</h3>
                    <p class="mt-1 text-sm text-slate-500">Try adjusting your filters or check back later.</p>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
