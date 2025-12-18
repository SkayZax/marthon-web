<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Avis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvisArticleController extends Controller
{
    /**
     * Enregistre un nouvel avis pour un article donné.
     */
    public function store(Request $request, int $articleId)
    {
        // 1. Validation
        $request->validate([
            'contenu' => 'required|string|min:3|max:1000',
        ]);

        // 2. Vérifier que l'article existe (optionnel car la foreign key le bloquerait, mais plus propre)
        $article = Article::findOrFail($articleId);

        // 3. Création
        Avis::create([
            'user_id' => Auth::id(),
            'article_id' => $article->id,
            'contenu' => $request->input('contenu'),
        ]);

        // 4. Retour
        return back()->with('success', 'Votre avis a été publié avec succès.');
    }

    // Plus tard, tu pourras ajouter ici :
    // public function destroy(Avis $avis) { ... }
    // public function update(Request $request, Avis $avis) { ... }
}