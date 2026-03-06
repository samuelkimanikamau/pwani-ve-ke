<x-layouts.app
    title="AI Trip Planner - Plan Your Coastal Kenya Adventure"
    metaDescription="Plan your perfect trip to Kenya's coast with our AI-powered trip planner. Get personalized itineraries for Mombasa, Kilifi, Kwale, Lamu, and more."
>
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-teal-900 via-teal-800 to-emerald-700 py-6 sm:py-16">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="trip-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1.5" fill="white"/></pattern></defs><rect width="100%" height="100%" fill="url(#trip-pattern)"/></svg>
        </div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm rounded-full px-3 sm:px-4 py-1 sm:py-1.5 mb-3 sm:mb-6">
                <svg class="w-4 h-4 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
                <span class="text-sm font-medium text-teal-100">Powered by AI</span>
            </div>
            <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">
                Plan Your Dream <span class="sm:hidden text-teal-300">Trip</span>
                <br class="hidden sm:block">
                <span class="hidden sm:inline text-teal-300">Coastal Adventure</span>
            </h1>
            <p class="hidden sm:block mt-4 text-lg text-teal-100 max-w-2xl mx-auto">
                Tell us your preferences and our AI will create a personalized day-by-day itinerary using real attractions, accommodations, and experiences from across the Pwani region.
            </p>
        </div>
    </section>

    {{-- Trip Planner Component --}}
    <section class="py-4 sm:py-12 bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <livewire:trip-planner />
        </div>
    </section>
</x-layouts.app>
