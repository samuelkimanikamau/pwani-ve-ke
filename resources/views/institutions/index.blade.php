<x-layouts.app title="Educational & Health Institutions" metaDescription="Find schools, universities, hospitals, and TVET institutions across Kenya's coastal counties. A directory of educational and healthcare facilities in the Pwani region.">
    <!-- Hero -->
    <section class="relative bg-pwani-900 py-16">
        <div class="absolute inset-0 bg-gradient-to-br from-pwani-900 to-pwani-950"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl font-bold text-white sm:text-4xl">Institutions</h1>
            <p class="mt-3 text-lg text-pwani-200">Schools, hospitals, universities, and TVET centres in the Pwani region</p>
        </div>
    </section>

    <!-- Filters -->
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4">
            <form method="GET" action="{{ route('institutions.index') }}" class="flex flex-wrap items-center gap-3">
                <select name="county" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500">
                    <option value="">All Counties</option>
                    @foreach($counties as $county)
                        <option value="{{ $county->slug }}" @selected(request('county') === $county->slug)>{{ $county->name }}</option>
                    @endforeach
                </select>
                <select name="type" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500">
                    <option value="">All Types</option>
                    @foreach($types as $value => $label)
                        <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @if(request()->hasAny(['county', 'type']))
                    <a href="{{ route('institutions.index') }}" class="text-sm text-teal-600 hover:text-teal-700">Clear filters</a>
                @endif
            </form>
        </div>
    </section>

    <!-- Listings -->
    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if($institutions->count())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach($institutions as $institution)
                        <x-cards.institution-card :institution="$institution" />
                    @endforeach
                </div>
                <div class="mt-10">
                    {{ $institutions->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" /></svg>
                    <h3 class="mt-4 text-lg font-medium text-slate-900">No institutions found</h3>
                    <p class="mt-1 text-sm text-slate-500">Try adjusting your filters or check back later.</p>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
