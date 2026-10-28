<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::whereNotNull('published_at')
            ->with('author')
            ->orderBy('published_at', 'desc')
            ->paginate(6);

        return view('public.articles.index', compact('articles'));
    }

    public function show(string $slug)
    {
        $article = Article::whereNotNull('published_at')
            ->where('slug', $slug)
            ->with('author')
            ->firstOrFail();

        // Convert markdown to clean safe HTML
        $renderedHtml = Str::markdown($article->content, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        $latest = Article::whereNotNull('published_at')
            ->where('id', '!=', $article->id)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return view('public.articles.show', compact('article', 'renderedHtml', 'latest'));
    }
}
