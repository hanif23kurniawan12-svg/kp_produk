<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Tampilkan daftar artikel kesehatan.
     */
    public function index(Request $request)
    {
        $query = Article::published();

        if ($request->filled('cari')) {
            $query->where('title', 'like', '%' . $request->cari . '%')
                  ->orWhere('content', 'like', '%' . $request->cari . '%');
        }

        $articles = $query->latest('published_at')->paginate(9)->withQueryString();

        return view('articles.index', compact('articles'));
    }

    /**
     * Tampilkan detail artikel.
     */
    public function show($slug)
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();
        
        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }
}
