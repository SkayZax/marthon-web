<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show($iduser)
    {
        // Charger toutes les relations importantes
        $user = User::with([
            'mesArticles',   // articles écrits
            'likes' => function ($query) {
        // Articles en cours de rédaction
        $query->where('en_ligne', true);

    }, // articles qu'il aime
            'suivis',        // utilisateurs suivis
            'suiveurs'       // utilisateurs qui le suivent
        ])->find($iduser);

        if (!$user && auth()->check()) {
            return redirect()->route('home', ['iduser' => auth()->id()]);
        }

        if (!$user) {
            abort(404);
        }

        $estSuivi = auth()->check() ? auth()->user()->suivis->contains($user->id) : false;

        // Récupère les rythmes préférés à partir des articles aimés
        $rythmesPref = $user->likes->map(fn($article) => $article->rythme)->filter()->unique('id');

        // Récupère les accessibilités préférées à partir des articles aimés
        $accessibilitesPref = $user->likes->map(fn($article) => $article->accessibilite)->filter()->unique('id');

        return view('home', compact('user', 'estSuivi', 'rythmesPref', 'accessibilitesPref'));
    }
}