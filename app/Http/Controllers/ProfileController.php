<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $user->load([
            'suivis',
            'likes',
            'mesArticles' => function ($query) {
                // Articles en cours de rédaction
                $query->where('en_ligne', false);
            },
        ]);

        return view('profile.show', [
            'user' => $user,
            'articlesEnCours' => $user->mesArticles,
            'articlesLikes' => $user->likes,
            'suivis' => $user->suivis,
        ]);
    }
}