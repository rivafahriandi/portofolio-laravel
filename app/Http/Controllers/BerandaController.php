<?php

namespace App\Http\Controllers;

use App\Models\Article;

class BerandaController extends Controller
{
    public function index()
    {
        $articles = Article::published()
            ->latest('published_at')
            ->take(6)
            ->get();

        return view('index', compact('articles'));
    }

    public function articleShow(string $slug)
    {
        $article = Article::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $recentArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('article-detail', compact('article', 'recentArticles'));
    }

    public function articleIndex()
    {
        $articles = Article::published()
            ->latest('published_at')
            ->paginate(9);

        return view('articles', compact('articles'));
    }
}
