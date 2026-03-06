<x-layouts.app title="About Discover Pwani" metaDescription="Discover Pwani is a comprehensive digital platform showcasing tourism, culture, and business across Kenya's six coastal counties.">
    <x-hero
        title="About Discover Pwani"
        subtitle="Connecting communities, promoting tourism, and celebrating the rich heritage of Kenya's Indian Ocean coastline"
        image="https://images.unsplash.com/photo-1590523741831-ab7e8b8f9c7f?w=1600&q=80"
    />

    <x-breadcrumbs :items="[['label' => 'About']]" />

    {{-- Mission & Vision --}}
    <section class="py-16 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="inline-block text-sm font-semibold text-teal-600 uppercase tracking-wider mb-2">Our Mission</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-slate-900">A Digital Gateway to Kenya's Coast</h2>
                    <p class="mt-4 text-lg text-slate-600 leading-relaxed">
                        Discover Pwani is a comprehensive digital platform dedicated to showcasing the best of Kenya's six coastal counties: Mombasa, Kwale, Kilifi, Tana River, Lamu, and Taita Taveta. We connect visitors, residents, and businesses through a centralised hub of information about attractions, accommodations, events, services, and cultural heritage across the Pwani region.
                    </p>
                    <p class="mt-4 text-slate-600 leading-relaxed">
                        Our goal is to support sustainable tourism, empower local businesses, preserve cultural heritage, and provide a reliable resource for anyone looking to explore, invest in, or learn about Kenya's stunning Indian Ocean coastline.
                    </p>
                </div>
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1602094777645-5701b6128003?w=800&q=80" alt="Lamu Old Town architecture" class="rounded-2xl shadow-lg w-full h-80 object-cover">
                    <div class="absolute -bottom-6 -left-6 bg-teal-600 text-white rounded-xl p-5 shadow-lg hidden sm:block">
                        <p class="text-3xl font-bold">640+</p>
                        <p class="text-sm text-teal-100">km of coastline</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats Counter --}}
    <section class="py-12 bg-gradient-to-r from-teal-700 via-teal-600 to-emerald-600">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6 text-center">
                <div>
                    <p class="text-3xl sm:text-4xl font-bold text-white">{{ $stats['counties'] }}</p>
                    <p class="mt-1 text-sm text-teal-100">Counties</p>
                </div>
                <div>
                    <p class="text-3xl sm:text-4xl font-bold text-white">{{ $stats['attractions'] }}</p>
                    <p class="mt-1 text-sm text-teal-100">Attractions</p>
                </div>
                <div>
                    <p class="text-3xl sm:text-4xl font-bold text-white">{{ $stats['accommodations'] }}</p>
                    <p class="mt-1 text-sm text-teal-100">Accommodations</p>
                </div>
                <div>
                    <p class="text-3xl sm:text-4xl font-bold text-white">{{ $stats['events'] }}</p>
                    <p class="mt-1 text-sm text-teal-100">Events</p>
                </div>
                <div>
                    <p class="text-3xl sm:text-4xl font-bold text-white">{{ $stats['businesses'] }}</p>
                    <p class="mt-1 text-sm text-teal-100">Businesses</p>
                </div>
                <div>
                    <p class="text-3xl sm:text-4xl font-bold text-white">{{ $stats['articles'] }}</p>
                    <p class="mt-1 text-sm text-teal-100">Articles</p>
                </div>
            </div>
        </div>
    </section>

    {{-- What We Offer --}}
    <section class="py-16 bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="inline-block text-sm font-semibold text-teal-600 uppercase tracking-wider mb-2">What We Offer</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900">Everything You Need to Explore the Coast</h2>
                <p class="mt-3 text-lg text-slate-600 max-w-2xl mx-auto">One platform bringing together tourism, business, culture, and community across the Pwani region.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                {{-- Tourism --}}
                <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow ring-1 ring-slate-200/60">
                    <div class="w-12 h-12 rounded-lg bg-teal-50 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Tourism & Attractions</h3>
                    <p class="mt-2 text-sm text-slate-600">Comprehensive guides to beaches, historical sites, national parks, marine reserves, and cultural experiences across all six coastal counties.</p>
                </div>
                {{-- Accommodation --}}
                <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow ring-1 ring-slate-200/60">
                    <div class="w-12 h-12 rounded-lg bg-blue-50 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Accommodation Directory</h3>
                    <p class="mt-2 text-sm text-slate-600">From luxury beach resorts and boutique hotels to budget-friendly guesthouses and eco-lodges, find the perfect place to stay along the coast.</p>
                </div>
                {{-- Events --}}
                <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow ring-1 ring-slate-200/60">
                    <div class="w-12 h-12 rounded-lg bg-amber-50 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Events Calendar</h3>
                    <p class="mt-2 text-sm text-slate-600">Stay up to date with cultural festivals, community events, sports tournaments, concerts, and entertainment happenings across the region.</p>
                </div>
                {{-- Business --}}
                <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow ring-1 ring-slate-200/60">
                    <div class="w-12 h-12 rounded-lg bg-purple-50 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Business Directory</h3>
                    <p class="mt-2 text-sm text-slate-600">Supporting local businesses by providing visibility and connecting them with customers, tourists, and investors across the coastal economy.</p>
                </div>
                {{-- Services --}}
                <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow ring-1 ring-slate-200/60">
                    <div class="w-12 h-12 rounded-lg bg-green-50 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Public Services</h3>
                    <p class="mt-2 text-sm text-slate-600">Information on government services, healthcare facilities, educational institutions, and other essential services across the six counties.</p>
                </div>
                {{-- Articles --}}
                <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow ring-1 ring-slate-200/60">
                    <div class="w-12 h-12 rounded-lg bg-rose-50 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Stories & Articles</h3>
                    <p class="mt-2 text-sm text-slate-600">Travel guides, cultural features, blue economy insights, and news celebrating the people, traditions, and development of the coast.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- The Pwani Region --}}
    <section class="py-16 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1 grid grid-cols-2 gap-4">
                    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&q=80" alt="Kenyan coast beach" class="rounded-xl h-48 w-full object-cover shadow-sm">
                    <img src="https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=600&q=80" alt="Tsavo wildlife" class="rounded-xl h-48 w-full object-cover shadow-sm">
                    <img src="https://images.unsplash.com/photo-1711802536772-0ef59886bc1b?w=600&q=80" alt="Swahili culture" class="rounded-xl h-48 w-full object-cover shadow-sm">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=600&q=80" alt="Indian Ocean" class="rounded-xl h-48 w-full object-cover shadow-sm">
                </div>
                <div class="order-1 lg:order-2">
                    <span class="inline-block text-sm font-semibold text-teal-600 uppercase tracking-wider mb-2">The Region</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-slate-900">Kenya's Coastal Paradise</h2>
                    <p class="mt-4 text-lg text-slate-600 leading-relaxed">
                        The Pwani region stretches over 640 kilometres along Kenya's Indian Ocean coastline, home to diverse communities, rich Swahili heritage, and stunning natural beauty.
                    </p>
                    <div class="mt-6 space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="mt-1 w-5 h-5 rounded-full bg-teal-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3 h-3 text-teal-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                            <p class="text-slate-600">From the bustling port city of <strong>Mombasa</strong> to the UNESCO World Heritage site of <strong>Lamu Old Town</strong></p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-1 w-5 h-5 rounded-full bg-teal-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3 h-3 text-teal-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                            <p class="text-slate-600">The wildlife-rich <strong>Tsavo ecosystem</strong>, the largest protected area in Kenya, spanning over 20,000 square kilometres</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-1 w-5 h-5 rounded-full bg-teal-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3 h-3 text-teal-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                            <p class="text-slate-600">Pristine beaches of <strong>Diani</strong> and <strong>Watamu</strong>, consistently ranked among Africa's finest</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-1 w-5 h-5 rounded-full bg-teal-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3 h-3 text-teal-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                            <p class="text-slate-600">Centuries-old <strong>Swahili culture</strong>, sacred Kaya forests, and vibrant coastal traditions</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Our Counties --}}
    <section class="py-16 bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <span class="inline-block text-sm font-semibold text-teal-600 uppercase tracking-wider mb-2">Our Counties</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900">Six Counties, One Coastline</h2>
                <p class="mt-3 text-lg text-slate-600 max-w-2xl mx-auto">Each county has its own character, attractions, and communities, together forming one of Africa's most captivating coastal regions.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($counties as $county)
                    <x-cards.county-card :county="$county" />
                @endforeach
            </div>
            <div class="mt-8 text-center">
                <a href="{{ route('counties.index') }}" class="inline-flex items-center gap-2 text-teal-600 hover:text-teal-700 font-semibold transition-colors">
                    Explore All Counties
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- Why Discover Pwani --}}
    <section class="py-16 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="inline-block text-sm font-semibold text-teal-600 uppercase tracking-wider mb-2">Why Discover Pwani</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900">Built for the Coast, by the Coast</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 rounded-full bg-teal-50 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Locally Rooted</h3>
                    <p class="mt-2 text-sm text-slate-600">Curated by people who know the coast intimately, with authentic information you won't find in generic travel guides.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-full bg-teal-50 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">All-in-One Platform</h3>
                    <p class="mt-2 text-sm text-slate-600">Tourism, business, services, events, and stories in one place. No more searching across dozens of websites for coastal information.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-full bg-teal-50 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Community First</h3>
                    <p class="mt-2 text-sm text-slate-600">Supporting local businesses, preserving cultural heritage, and ensuring coastal communities benefit from sustainable tourism growth.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Banner --}}
    <section class="py-16 bg-gradient-to-r from-teal-700 via-teal-600 to-emerald-600">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl sm:text-4xl font-bold text-white">Ready to Explore the Coast?</h2>
            <p class="mt-4 text-lg text-teal-100 max-w-xl mx-auto">
                Whether you're planning a holiday, looking for a business, or simply curious about Kenya's coastal heritage, Discover Pwani is your starting point.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('attractions.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-white text-teal-700 hover:bg-teal-50 px-6 py-3 font-semibold transition-colors shadow-lg">
                    Browse Attractions
                </a>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-lg border-2 border-white/50 text-white hover:bg-white/10 px-6 py-3 font-semibold transition-colors">
                    Get in Touch
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
