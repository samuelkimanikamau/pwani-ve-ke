<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\County;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::where('status', 'published')
            ->with(['county', 'category', 'author']);

        if ($request->filled('county')) {
            $query->whereHas('county', fn ($q) => $q->where('slug', $request->county));
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $articles = $query->orderByDesc('published_at')->paginate(12)->withQueryString();

        $counties = County::where('is_active', true)->orderBy('name')->get();
        $categories = Category::where('type', 'article')->where('is_active', true)->orderBy('name')->get();

        return view('articles.index', compact('articles', 'counties', 'categories'));
    }

    public function show(Article $article)
    {
        abort_unless($article->status === 'published', 404);

        $article->load(['county', 'category', 'author']);
        $article->increment('views_count');

        $related = Article::where('status', 'published')
            ->where('id', '!=', $article->id)
            ->where(fn ($q) => $q->where('county_id', $article->county_id)->orWhere('category_id', $article->category_id))
            ->with(['county', 'category', 'author'])
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        return view('articles.show', compact('article', 'related'));
    }
}
