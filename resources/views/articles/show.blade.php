@php
$seoJsonLd = json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $article->title,
    'description' => Str::limit($article->excerpt ?? '', 200),
    'url' => route('articles.show', $article),
    'image' => $article->image_url,
    'datePublished' => $article->published_at?->toIso8601String(),
    'dateModified' => $article->updated_at?->toIso8601String(),
    'author' => $article->author ? ['@type' => 'Person', 'name' => $article->author->name] : null,
    'publisher' => ['@type' => 'Organization', 'name' => 'Discover Pwani', 'url' => config('app.url')],
    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => route('articles.show', $article)],
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<x-layouts.app
    :title="$article->title"
    :metaDescription="Str::limit($article->excerpt ?? $article->content, 160)"
    :ogImage="$article->image_url"
    ogType="article"
    :jsonLd="$seoJsonLd"
>
    <!-- Article Header -->
    <article>
        <!-- Featured Image -->
        @if($article->image_url)
            <div class="relative h-64 bg-slate-200 sm:h-80 lg:h-[28rem]">
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
            </div>
        @endif

        <!-- Article Content - Clean Reading Layout -->
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-10">
            <!-- Meta -->
            <div class="flex flex-wrap items-center gap-3 text-sm text-slate-500">
                @if($article->type)
                    <span class="rounded-full {{ $article->type === 'news' ? 'bg-red-50 text-red-700' : 'bg-teal-50 text-teal-700' }} px-2.5 py-0.5 text-xs font-semibold capitalize">{{ $article->type }}</span>
                @endif
                @if($article->category)
                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">{{ $article->category->name }}</span>
                @endif
                @if($article->county)
                    <span class="inline-flex items-center gap-1">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        {{ $article->county->name }}
                    </span>
                @endif
            </div>

            <!-- Title -->
            <h1 class="mt-4 text-3xl font-bold text-slate-900 sm:text-4xl leading-tight">{{ $article->title }}</h1>

            <!-- Author & Date -->
            <div class="mt-4 flex items-center gap-4 border-b border-slate-200 pb-6">
                @if($article->author)
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-teal-100 text-teal-700 font-semibold">
                            {{ strtoupper(substr($article->author->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-800">{{ $article->author->name }}</p>
                            @if($article->published_at)
                                <p class="text-xs text-slate-500">{{ $article->published_at->format('F j, Y') }}</p>
                            @endif
                        </div>
                    </div>
                @elseif($article->published_at)
                    <p class="text-sm text-slate-500">Published {{ $article->published_at->format('F j, Y') }}</p>
                @endif
                @if($article->views_count)
                    <span class="ml-auto text-xs text-slate-400">{{ number_format($article->views_count) }} views</span>
                @endif
            </div>

            <!-- Excerpt -->
            @if($article->excerpt)
                <p class="mt-6 text-lg text-slate-600 leading-relaxed font-medium">{{ $article->excerpt }}</p>
            @endif

            <!-- Content -->
            @if($article->content)
                <div class="mt-8 prose prose-slate prose-lg max-w-none prose-headings:text-slate-900 prose-a:text-teal-600 prose-a:no-underline hover:prose-a:underline prose-img:rounded-lg">
                    {!! $article->content !!}
                </div>
            @endif

            <!-- Gallery -->
            @if($article->gallery_urls && count($article->gallery_urls))
                <div class="mt-10">
                    <div class="grid grid-cols-2 gap-3">
                        @foreach($article->gallery_urls as $imageUrl)
                            <div class="aspect-[4/3] overflow-hidden rounded-lg bg-slate-200">
                                <img src="{{ $imageUrl }}" alt="" class="h-full w-full object-cover">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </article>

    <!-- Related Articles -->
    @if($related->count())
        <section class="border-t border-slate-200 bg-slate-50 py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-slate-900">Related Articles</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($related as $item)
                        <x-cards.article-card :article="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
