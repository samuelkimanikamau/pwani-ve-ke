<x-layouts.app title="Coastal Counties of Kenya" metaDescription="Explore Kenya's six coastal counties: Mombasa, Kwale, Kilifi, Tana River, Lamu, and Taita Taveta. Discover attractions, accommodations, events, and culture in each county.">
    <x-hero title="Coastal Counties" subtitle="Explore six unique counties along Kenya's stunning Indian Ocean coastline" />

    <x-breadcrumbs :items="[['label' => 'Counties']]" />

    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if($counties->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($counties as $county)
                        <x-cards.county-card :county="$county" />
                    @endforeach
                </div>
            @else
                <x-empty-state title="No counties found" message="County information is being prepared. Please check back soon." icon="map" />
            @endif
        </div>
    </section>
</x-layouts.app>
