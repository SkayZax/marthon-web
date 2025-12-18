<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Avis;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $topTendances = Article::with(['editeur', 'rythme', 'accessibilite', 'conclusion'])
            ->where('en_ligne', true)
            ->orderByDesc('nb_vues')
            ->take(3)
            ->get();
        
        $recentArticles = Article::with(['editeur', 'rythme', 'accessibilite', 'conclusion'])
            ->where('en_ligne', true)
            ->orderByDesc('created_at')
            ->take(3)
            ->get();
        
        $totalArticles = Article::where('en_ligne', true)->count();
        $totalVues = Article::where('en_ligne', true)->sum('nb_vues');
        $totalAvis = Avis::count();
        
        return view('welcome', [
            'topTendances' => $topTendances,
            'recentArticles' => $recentArticles,
            'totalArticles' => $totalArticles,
            'totalVues' => $totalVues,
            'totalAvis' => $totalAvis
        ]);
    }

    public function articles()
    {
        $articles = Article::with(['editeur', 'rythme', 'accessibilite', 'conclusion'])
            ->where('en_ligne', true)
            ->orderByDesc('nb_vues')
            ->take(6)
            ->get();
        
        $totalArticles = Article::where('en_ligne', true)->count();
        
        return view('articles.index', [
            'articles' => $articles,
            'totalArticles' => $totalArticles
        ]);
    }

    public function loadMore(Request $request)
    {
        $offset = $request->input('offset', 6);
        $limit = 3;
        
        $articles = Article::with(['editeur', 'rythme', 'accessibilite', 'conclusion'])
            ->where('en_ligne', true)
            ->orderByDesc('nb_vues')
            ->skip($offset)
            ->take($limit)
            ->get();
        
        $html = '';
        foreach ($articles as $index => $article) {
            $html .= view('components.article.article-card', [
                'article' => $article,
                'imageIndex' => min($offset + $index + 1, 15)
            ])->render();
        }
        
        $totalArticles = Article::where('en_ligne', true)->count();
        
        return response()->json([
            'html' => $html,
            'hasMore' => ($offset + $limit) < $totalArticles
        ]);
    }

    public function show(int $id)
    {
        $article = Article::with([
            'editeur',
            'rythme',
            'accessibilite',
            'conclusion',
            'avis.user',
            'likes',
        ])
            ->where('en_ligne', true)
            ->findOrFail($id);

        $article->increment('nb_vues');

        $likesPositifs = $article->likes->where('pivot.nature', true)->count();
        $likesNegatifs = $article->likes->where('pivot.nature', false)->count();

        return view('articles.show', [
            'article' => $article,
            'likesPositifs' => $likesPositifs,
            'likesNegatifs' => $likesNegatifs,
        ]);
    }
}