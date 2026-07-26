<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::published()->orderByDesc('published_at');

        if ($request->filled('kategori')) {
            $query->where('category', $request->kategori);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($qb) use ($q) {
                $qb->where('title', 'like', "%{$q}%")
                   ->orWhere('excerpt', 'like', "%{$q}%");
            });
        }

        $articles   = $query->paginate(9)->withQueryString();
        $categories = Article::categories();
        $recent     = Article::published()->orderByDesc('published_at')->take(5)->get();

        return view('artikel.index', compact('articles', 'categories', 'recent'));
    }

    public function show(string $slug)
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();

        // Increment views
        $article->increment('views');

        $related = Article::published()
            ->where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $categories = Article::categories();

        return view('artikel.show', compact('article', 'related', 'categories'));
    }
}
