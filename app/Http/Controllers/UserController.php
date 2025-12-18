<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show($iduser)
    {
        $user = User::find($iduser);

        // Si l'utilisateur n'existe pas, redirige vers l'utilisateur connecté
        if (!$user && auth()->check()) {
            return redirect()->route('home', ['iduser' => auth()->id()]);
        }

        // Si pas d'utilisateur connecté non plus, renvoie 404
        if (!$user) {
            abort(404);
        }

        return view('home', compact('user'));
    }
}