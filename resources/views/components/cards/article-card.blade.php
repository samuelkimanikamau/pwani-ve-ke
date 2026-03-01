@props(['article'])

<a href="{{ route('articles.show', $article->slug) }}" class="group block overflow-hidden rounded-xl bg-white shadow-sm transition hover:shadow-md">
    <div class="aspect-[16/9] overflow-hidden bg-slate-200">
        @if($article->image_url)
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center text-slate-400">
                <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
            </div>
        @endif
    </div>
    <div class="p-4">
        @if($article->category)
            <span class="rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-medium text-teal-700">{{ $article->category->name }}</span>
        @endif
        <h3 class="mt-2 text-lg font-semibold text-slate-800 group-hover:text-teal-600 line-clamp-2">{{ $article->title }}</h3>
        @if($article->excerpt)
            <p class="mt-1 line-clamp-2 text-sm text-slate-600">{{ $article->excerpt }}</p>
        @endif
        <div class="mt-3 flex items-center gap-3 text-xs text-slate-400">
            @if($article->published_at)
                <span>{{ $article->published_at->format('M j, Y') }}</span>
            @endif
            @if($article->author)
                <span>By {{ $article->author->name }}</span>
            @endif
        </div>
    </div>
</a>
