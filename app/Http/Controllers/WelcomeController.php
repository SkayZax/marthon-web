<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class WelcomeController extends Controller
{
    public function index()
    {
        // Si tu veux des stats ou articles
        $topTendances = Article::where('en_ligne', 1)->orderBy('vues', 'desc')->take(6)->get();
        $recentArticles = Article::where('en_ligne', 1)->orderBy('created_at', 'desc')->take(6)->get();

        $totalArticles = Article::count();
        $totalVues = Article::sum('vues');
        $totalAvis = Article::sum('avis');

        return view('welcome', compact('topTendances', 'recentArticles', 'totalArticles', 'totalVues', 'totalAvis'));
    }
}