<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;


// --------------
// PAGES ARTICLES
// --------------

Route::get('/articles/create', [ArticleController::class, 'create'])
    ->middleware('auth')
    ->name('articles.create');

Route::post('/articles', [ArticleController::class, 'store'])
    ->middleware('auth')
    ->name('articles.store');

Route::get('/articles/{id}', [ArticleController::class, 'show'])
    ->whereNumber('id')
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