<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function toggle($id)
    {
        $userToFollow = User::findOrFail($id);
        $user = auth()->user();

        // Interdiction de se suivre soi-même
        if ($user->id === $userToFollow->id) {
            return back();
        }

        // Si déjà suivi → unfollow
        if ($user->suivis()->where('suivi_id', $userToFollow->id)->exists()) {
            $user->suivis()->detach($userToFollow->id);
        }
        // Sinon → follow
        else {
            $user->suivis()->attach($userToFollow->id);
        }

        return back();
    }
}