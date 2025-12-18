<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use Illuminate\Http\Request;
use App\Models\Article;

class WelcomeController extends Controller
{
    public function index()
    {
        // Articles à afficher sur la page
        $topTendances = Article::where('en_ligne', 1)
            ->orderByDesc('nb_vues')
            ->take(6)
            ->get();

        $recentArticles = Article::where('en_ligne', 1)
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        // Statistiques globales
        $totalArticles = Article::count();       // tous les articles, même hors ligne
        $totalVues = Article::sum('nb_vues');    // toutes les vues
        $totalAvis = Avis::count();               // tous les avis

        return view('welcome', compact('topTendances', 'recentArticles', 'totalArticles', 'totalVues', 'totalAvis'));
    }
}