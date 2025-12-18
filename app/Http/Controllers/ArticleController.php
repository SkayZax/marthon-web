<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Article;
use App\Models\Avis;
use App\Models\Conclusion;
use App\Models\Rythme;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only(['create', 'store']);
    }


    public function index()
    {
        $topTendances = Article::with(['editeur', 'rythme', 'accessibilite', 'conclusion'])
            ->where('en_ligne', true)
            ->orderByDesc('nb_vues')
            ->take(6)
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

    public function articles(Request $request)
    {
        $query = Article::with(['editeur', 'rythme', 'accessibilite', 'conclusion'])
            ->where('en_ligne', true);

        // Filtrage par recherche
        if ($request->filled('search')) {
            $query->where('titre', 'like', '%' . $request->search . '%')
                ->orWhere('texte', 'like', '%' . $request->search . '%');
        }

        // Filtrage par rythme
        if ($request->filled('rythme_id')) {
            $query->where('rythme_id', $request->rythme_id);
        }

        // Filtrage par accessibilité
        if ($request->filled('accessibilite_id')) {
            $query->where('accessibilite_id', $request->accessibilite_id);
        }

        // Filtrage par conclusion
        if ($request->filled('conclusion_id')) {
            $query->where('conclusion_id', $request->conclusion_id);
        }

        // Pagination ou limite
        $articles = $query->orderByDesc('nb_vues')->take(6)->get();
        $totalArticles = $query->count();

        // On récupère les options pour les filtres
        $rythmes = Rythme::orderBy('texte')->get();
        $accessibilites = Accessibilite::orderBy('texte')->get();
        $conclusions = Conclusion::orderBy('texte')->get();

        return view('articles.index', [
            'articles' => $articles,
            'totalArticles' => $totalArticles,
            'rythmes' => $rythmes,
            'accessibilites' => $accessibilites,
            'conclusions' => $conclusions
        ]);
    }

    public function loadMore(Request $request)
    {
        $offset = $request->input('offset', 6);
        $limit = 6;
        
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

    /**
     * Affiche le formulaire de création d'un article.
     */
    public function create()
    {
        return view('articles.create', [
            'rythmes' => Rythme::query()->orderBy('texte')->get(),
            'accessibilites' => Accessibilite::query()->orderBy('texte')->get(),
            'conclusions' => Conclusion::query()->orderBy('texte')->get(),
        ]);
    }


    public function edit(int $id)
    {
        $article = Article::findOrFail($id);

        // Vérifie que l'utilisateur connecté est l'auteur
        if ($article->user_id !== auth()->id()) {
            abort(403, "Vous n'avez pas la permission d'éditer cet article.");
        }

        return view('articles.edit', [
            'article' => $article,
            'rythmes' => Rythme::orderBy('texte')->get(),
            'accessibilites' => Accessibilite::orderBy('texte')->get(),
            'conclusions' => Conclusion::orderBy('texte')->get(),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $article = Article::findOrFail($id);

        if ($article->user_id !== auth()->id()) {
            abort(403, "Vous n'avez pas la permission de modifier cet article.");
        }

        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'resume' => ['required', 'string'],
            'texte' => ['required', 'string'],
            'image' => ['required', 'url', 'max:8192'],
            'media' => ['nullable', 'string', 'max:255'],
            'en_ligne' => ['nullable', 'boolean'],

            'rythme_id' => ['required', 'integer', 'exists:rythmes,id'],
            'accessibilite_id' => ['required', 'integer', 'exists:accessibilites,id'],
            'conclusion_id' => ['required', 'integer', 'exists:conclusions,id'],
        ]);

        $article->update([
            'titre' => $validated['titre'],
            'resume' => $validated['resume'],
            'texte' => $validated['texte'],
            'image' => $validated['image'],
            'media' => $validated['media'] ?? null,
            'en_ligne' => (bool) ($validated['en_ligne'] ?? false),
            'rythme_id' => $validated['rythme_id'],
            'accessibilite_id' => $validated['accessibilite_id'],
            'conclusion_id' => $validated['conclusion_id'],
        ]);

        return redirect()->route('articles.edit', $article->id)
            ->with('success', 'Article mis à jour avec succès !');
    }


    public function toggleEnLigne(int $id)
    {
        $article = Article::findOrFail($id);

        // Vérifie que l'utilisateur connecté est l'auteur
        if ($article->user_id !== auth()->id()) {
            abort(403, "Vous n'avez pas la permission de modifier cet article.");
        }

        // Bascule en_ligne
        $article->en_ligne = !$article->en_ligne;
        $article->save();

        return redirect()->back()
            ->with('success', $article->en_ligne ? 'Article mis en ligne !' : 'Article retiré de la ligne !');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'resume' => ['required', 'string'],
            'texte' => ['required', 'string'],
            'image' => ['required', 'url', 'max:8192'],
            'media' => ['required', 'string', 'max:255'],
            'en_ligne' => ['nullable', 'boolean'],

            'rythme_id' => ['required', 'integer', 'exists:rythmes,id'],
            'accessibilite_id' => ['required', 'integer', 'exists:accessibilites,id'],
            'conclusion_id' => ['required', 'integer', 'exists:conclusions,id'],
        ]);

        $article = Article::create([
            'titre' => $validated['titre'],
            'resume' => $validated['resume'],
            'texte' => $validated['texte'],
            'image' => $validated['image'],
            'media' => $validated['media'],
            'en_ligne' => (bool) ($validated['en_ligne'] ?? false),
            'nb_vues' => 0,
            'user_id' => $request->user()->id,
            'rythme_id' => $validated['rythme_id'],
            'accessibilite_id' => $validated['accessibilite_id'],
            'conclusion_id' => $validated['conclusion_id'],
        ]);

        return redirect()->route('articles.show', $article->id)
            ->with('success', 'Article créé avec succès !');
    }


    public function show(int $id)
    {
        // Récupère l'article sans filtrer sur en_ligne pour pouvoir vérifier ensuite
        $article = Article::query()
            ->with([
                'editeur',
                'rythme',
                'accessibilite',
                'conclusion',
                'avis.user',
                'likes',
            ])
            ->findOrFail($id);

        // Si l'article n'est pas en ligne
        if (!$article->en_ligne) {
            // Redirige vers la page d'édition de l'article
            return redirect()->route('articles.edit', $article->id);
        }

        // Sinon, incrémente les vues et affiche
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
    public function handleLike(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        $userId = auth()->id();
        $nature = $request->input('nature'); //

        $article->likes()->syncWithoutDetaching([
            $userId => ['nature' => $nature]
        ]);

        return back()->with('status', 'Votre avis a été mis à jour !');
    }

}