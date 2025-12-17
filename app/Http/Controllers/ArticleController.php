<?php

namespace App\Http\Controllers;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {

        $articles = Article::with(['editeur', 'rythme', 'accessibilite', 'conclusion'])
            ->where('en_ligne', true)
            ->latest()
            ->get();
        return view('welcome', [
            'articles' => $articles
        ]);
    }
}
