<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show($iduser)
    {
        // Récupère l'utilisateur ou renvoie une 404 si non trouvé
        $user = User::findOrFail($iduser);

        // Passe la variable $user à la vue
        return view('home', compact('user'));
    }
}
