<x-layouts.app title="Government Services - Coastal Kenya" metaDescription="Access government services across Kenya's coastal counties. Find county government offices, healthcare services, emergency contacts, and public administration resources.">
    <!-- Hero -->
    <section class="relative bg-pwani-900 py-16">
        <div class="absolute inset-0 bg-gradient-to-br from-pwani-900 to-pwani-950"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl font-bold text-white sm:text-4xl">Government Services</h1>
            <p class="mt-3 text-lg text-pwani-200">Access county government, healthcare, and emergency services</p>
        </div>
    </section>

    <!-- Filters -->
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4">
            <form method="GET" action="{{ route('services.index') }}" class="flex flex-wrap items-center gap-3">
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
                    <a href="{{ route('services.index') }}" class="text-sm text-teal-600 hover:text-teal-700">Clear filters</a>
                @endif
            </form>
        </div>
    </section>

    <!-- Listings -->
    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if($services->count())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($services as $service)
                        <x-cards.service-card :service="$service" />
                    @endforeach
                </div>
                <div class="mt-10">
                    {{ $services->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" /></svg>
                    <h3 class="mt-4 text-lg font-medium text-slate-900">No services found</h3>
                    <p class="mt-1 text-sm text-slate-500">Try adjusting your filters or check back later.</p>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
