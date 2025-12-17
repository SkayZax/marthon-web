<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Rythme;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {

        $articles = Article::with(['editeur', 'rythme', 'accessibilite', 'conclusion'])
            ->where('en_ligne', true)
            ->orderByDesc('nb_vues')
            ->take(3)
            ->get();
        return view('welcome', [
            'articles' => $articles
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


    public function showRythme( $id)
    {
        $articles = Article::where('rythme_id', $id)
            ->with(['editeur', 'rythme', 'accessibilite', 'conclusion'])
            ->where('en_ligne', true)
            ->latest()
            ->get();

        return view('articles.rythme', [
            'articles' => $articles
        ]);
    }
}