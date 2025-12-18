<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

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
            'likes' => function ($query) {
                // Articles en cours de rédaction
                $query->where('en_ligne', true);

            },

            'mesArticles' => function ($query) {
                // Articles en cours de rédaction
                $query->where('en_ligne', false);

            },

        ]);

        $articlesPublies = Article::where('user_id', $user->id)
            ->where('en_ligne', true)
            ->with(['rythme', 'accessibilite', 'conclusion'])
            ->orderByDesc('created_at')
            ->get();





        return view('profile.show', [
            'user' => $user,
            'articlesEnCours' => $user->mesArticles,
            'articlesLikes' => $user->likes,
            'suivis' => $user->suivis,
            'articlesPublies' => $articlesPublies,
        ]);
    }

    public function edit()
    {
        return view('profile.edit', [
            'user' => auth()->user(),
        ]);
    }


    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email,' . $user->id],
            'password' => ['nullable','string','min:8','confirmed'],
            'current_password' => ['nullable','current_password'],
            'avatar' => ['nullable','image','max:2048'],
        ]);

        // Sécurité : mot de passe actuel requis si email ou mdp changé
        if (
            ($request->email !== $user->email || !empty($request->password))
            && !Hash::check($request->current_password, $user->password)
        ) {
            return back()
                ->withErrors(['current_password' => 'Mot de passe actuel incorrect'])
                ->withInput();
        }

        // Upload avatar
        if ($request->hasFile('avatar')) {

            // (optionnel) supprimer l’ancien
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path; // 👈 chemin RELATIF UNIQUEMENT
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('profile.show')
            ->with('success', 'Profil mis à jour avec succès');
    }

    public function destroy(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'password' => ['required','current_password'],
        ]);

        $user->delete();

        return redirect('/')->with('success', 'Votre compte a été supprimé.');
    }
}