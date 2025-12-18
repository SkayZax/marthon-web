<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show($iduser)
    {
        $user = User::with(['suivis', 'suiveurs'])->find($iduser);

        if (!$user && auth()->check()) {
            return redirect()->route('home', ['iduser' => auth()->id()]);
        }

        if (!$user) {
            abort(404);
        }

        return view('home', compact('user'));
    }
}