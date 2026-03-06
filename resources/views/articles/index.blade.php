<x-layouts.app title="Articles & News - Coastal Kenya" metaDescription="Read travel guides, cultural features, conservation stories, and the latest news from Kenya's six coastal counties. Expert articles about the Swahili coast, wildlife, cuisine, and blue economy.">
    <!-- Hero -->
    <section class="relative bg-pwani-900 py-16">
        <div class="absolute inset-0 bg-gradient-to-br from-pwani-900 to-pwani-950"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl font-bold text-white sm:text-4xl">Articles & News</h1>
            <p class="mt-3 text-lg text-pwani-200">Stories, insights, and updates from the Pwani region</p>
        </div>
    </section>

    <!-- Filters -->
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4">
            <form method="GET" action="{{ route('articles.index') }}" class="flex flex-wrap items-center gap-3">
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
                <select name="type" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500">
                    <option value="">All Types</option>
                    <option value="article" @selected(request('type') === 'article')>Articles</option>
                    <option value="news" @selected(request('type') === 'news')>News</option>
                </select>
                @if(request()->hasAny(['county', 'category', 'type']))
                    <a href="{{ route('articles.index') }}" class="text-sm text-teal-600 hover:text-teal-700">Clear filters</a>
                @endif
            </form>
        </div>
    </section>

    <!-- Listings -->
    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if($articles->count())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach($articles as $article)
                        <x-cards.article-card :article="$article" />
                    @endforeach
                </div>
                <div class="mt-10">
                    {{ $articles->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" /></svg>
                    <h3 class="mt-4 text-lg font-medium text-slate-900">No articles found</h3>
                    <p class="mt-1 text-sm text-slate-500">Try adjusting your filters or check back later.</p>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
