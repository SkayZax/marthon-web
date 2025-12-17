<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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
            'email' => ['required','email','max:255','unique:users,email,'.$user->id],
            'password' => ['nullable','string','min:8','confirmed'],
            'current_password' => ['required_if:email,'.$user->email.'|required_if:password,', 'nullable', 'current_password'],
        ]);

        if (($request->email !== $user->email || !empty($request->password)) && !Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Mot de passe actuel incorrect'])->withInput();
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if(!empty($validated['password'])){
            $user->password = bcrypt($validated['password']);
        }

        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profil mis à jour avec succès');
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