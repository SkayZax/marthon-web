<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

// --------------
// PAGES PROFILE
// --------------

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --------------
// PAGES ARTICLES
// --------------

Route::get('/articles/{id}', [ArticleController::class, 'show'])
    ->name("articles.show");


// --------------------
// PAGES LOGIN/REGISTER
// --------------------

Route::get('/login', function () {
    return view('auth.login');
})->name("login");

Route::get('/register', function () {
    return view('auth.register');
})->name("register");




// -----------------
// PAGES STATIQUES
// -----------------

// Page de l'accueil
Route::get('/', [ArticleController::class, 'index'])->name('accueil');

// Page personnel de l'utilisateur
Route::get('/home', function () {
    return view('home');
})->name("home");

// Page de contact
Route::get('/contact', function () {
    return view('static.contact');
})->name("contact");

// Page à propos
Route::get('/apropos', function () {
    return view('static.apropos');
})->name("apropos");