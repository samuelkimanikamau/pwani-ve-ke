<header class="bg-pwani-900 sticky top-0 z-50 shadow-lg" x-data="{ mobileOpen: false }">
    <!-- Top bar -->
    <div class="bg-pwani-950 text-pwani-200 text-xs">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex items-center justify-between h-8">
            <span>Kenya's Coastal Counties Portal</span>
            <div class="hidden sm:flex items-center gap-4">
                <a href="mailto:info@discoverpwani.ke" class="hover:text-white transition-colors">info@discoverpwani.ke</a>
            </div>
        </div>
    </div>

    <!-- Main navigation -->
    <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-2 shrink-0">
                <svg class="h-8 w-8 text-pwani-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 3C7.5 3 4 7 4 12s3.5 9 8 9c1.5 0 3-.5 4-1.5" stroke-linecap="round"/>
                    <path d="M9 8c1.5-1 3.5-1 5 0M8 12c2-1.5 6-1.5 8 0M9 16c1.5 1 3.5 1 5 0" stroke-linecap="round"/>
                </svg>
                <span class="text-white text-xl font-bold tracking-tight">Discover Pwani</span>
            </a>

            <!-- Desktop navigation -->
            <div class="hidden lg:flex items-center gap-1">
                <!-- Counties dropdown -->
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button class="text-pwani-100 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium transition-colors inline-flex items-center gap-1"
                            @click="open = !open">
                        Counties
                        <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute left-0 top-full mt-1 w-56 bg-white rounded-lg shadow-xl ring-1 ring-black/5 py-2 z-50">
                        <a href="{{ url('/counties/mombasa') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-pwani-50 hover:text-pwani-700">Mombasa</a>
                        <a href="{{ url('/counties/kilifi') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-pwani-50 hover:text-pwani-700">Kilifi</a>
                        <a href="{{ url('/counties/kwale') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-pwani-50 hover:text-pwani-700">Kwale</a>
                        <a href="{{ url('/counties/tana-river') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-pwani-50 hover:text-pwani-700">Tana River</a>
                        <a href="{{ url('/counties/lamu') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-pwani-50 hover:text-pwani-700">Lamu</a>
                        <a href="{{ url('/counties/taita-taveta') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-pwani-50 hover:text-pwani-700">Taita Taveta</a>
                    </div>
                </div>

                <a href="{{ url('/attractions') }}" class="text-pwani-100 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium transition-colors">Attractions</a>
                <a href="{{ url('/accommodations') }}" class="text-pwani-100 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium transition-colors">Accommodations</a>
                <a href="{{ url('/events') }}" class="text-pwani-100 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium transition-colors">Events</a>
                <a href="{{ url('/businesses') }}" class="text-pwani-100 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium transition-colors">Businesses</a>
                <a href="{{ url('/services') }}" class="text-pwani-100 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium transition-colors">Services</a>
                <a href="{{ url('/articles') }}" class="text-pwani-100 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium transition-colors">Articles</a>
                <a href="{{ url('/trip-planner') }}" class="text-teal-300 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium transition-colors inline-flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
                    Trip Planner
                </a>
            </div>

            <!-- Mobile menu button -->
            <button @click="mobileOpen = !mobileOpen" class="lg:hidden text-pwani-200 hover:text-white p-2 rounded-md" aria-label="Toggle menu">
                <svg x-show="!mobileOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileOpen" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Mobile navigation -->
        <div x-show="mobileOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             x-cloak
             class="lg:hidden border-t border-pwani-800 pb-4">

            <!-- Counties section -->
            <div x-data="{ countyOpen: false }" class="pt-2">
                <button @click="countyOpen = !countyOpen" class="w-full flex items-center justify-between text-pwani-100 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium">
                    Counties
                    <svg class="w-4 h-4 transition-transform" :class="countyOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="countyOpen" x-collapse class="pl-4 space-y-1">
                    <a href="{{ url('/counties/mombasa') }}" class="block text-pwani-200 hover:text-white px-3 py-1.5 text-sm">Mombasa</a>
                    <a href="{{ url('/counties/kilifi') }}" class="block text-pwani-200 hover:text-white px-3 py-1.5 text-sm">Kilifi</a>
                    <a href="{{ url('/counties/kwale') }}" class="block text-pwani-200 hover:text-white px-3 py-1.5 text-sm">Kwale</a>
                    <a href="{{ url('/counties/tana-river') }}" class="block text-pwani-200 hover:text-white px-3 py-1.5 text-sm">Tana River</a>
                    <a href="{{ url('/counties/lamu') }}" class="block text-pwani-200 hover:text-white px-3 py-1.5 text-sm">Lamu</a>
                    <a href="{{ url('/counties/taita-taveta') }}" class="block text-pwani-200 hover:text-white px-3 py-1.5 text-sm">Taita Taveta</a>
                </div>
            </div>

            <a href="{{ url('/attractions') }}" class="block text-pwani-100 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium">Attractions</a>
            <a href="{{ url('/accommodations') }}" class="block text-pwani-100 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium">Accommodations</a>
            <a href="{{ url('/events') }}" class="block text-pwani-100 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium">Events</a>
            <a href="{{ url('/businesses') }}" class="block text-pwani-100 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium">Businesses</a>
            <a href="{{ url('/services') }}" class="block text-pwani-100 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium">Services</a>
            <a href="{{ url('/articles') }}" class="block text-pwani-100 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium">Articles</a>
            <a href="{{ url('/trip-planner') }}" class="flex items-center gap-1 text-teal-300 hover:text-white hover:bg-pwani-800 px-3 py-2 rounded-md text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
                Trip Planner
            </a>
        </div>
    </nav>
</header>
