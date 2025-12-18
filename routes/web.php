<?php

use App\Http\Controllers\AvisArticleController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WelcomeController;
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

Route::get('/articles', [ArticleController::class, 'articles'])->name('articles.index');
Route::get('/articles/load-more', [ArticleController::class, 'loadMore'])->name('articles.load-more');

Route::get('/articles/create', [ArticleController::class, 'create'])
    ->middleware('auth')
    ->name('articles.create');

Route::get('/articles/{id}/edit', [ArticleController::class, 'edit'])
    ->middleware('auth')
    ->name('articles.edit');

Route::middleware('auth')->group(function () {
    Route::put('/articles/{id}/toggle', [ArticleController::class, 'toggleEnLigne'])
        ->name('articles.toggle');
});

Route::put('/articles/{id}', [ArticleController::class, 'update'])
    ->middleware('auth')
    ->name('articles.update');

Route::post('/articles', [ArticleController::class, 'store'])
    ->middleware('auth')
    ->name('articles.store');

Route::get('/articles/{id}', [ArticleController::class, 'show'])
    ->name("articles.show");

Route::get('/articles/rythme/{id}', [ArticleController::class, 'showRythme'])
    ->name("articles.rythme");
Route::post('/articles/{id}/like', [ArticleController::class, 'handleLike'])->name('articles.like');

Route::post('/articles/{id}/avis', [AvisArticleController::class, 'store'])
    ->middleware('auth')
    ->name('articles.avis.store');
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
// PAGES USER
// -----------------
Route::middleware('auth')->group(function () {
    Route::post('/user/{id}/follow', [FollowController::class, 'toggle'])->name('user.follow');
});
Route::get('/home/{iduser}', [UserController::class, 'show'])->name('home');
Route::get('/home', function () {
    return redirect('/home/' . auth()->id());
})->middleware('auth');

// --------------------
// PAGES Erreur 404
// --------------------

Route::fallback(function () {
    return response()
        ->view('errors.404', [], 404);
});


// -----------------
// PAGES STATIQUES
// -----------------

// Page de l'accueil
Route::get('/', [WelcomeController::class, 'index'])->name('accueil');

// Page de contact
Route::get('/contact', function () {
    return view('static.contact');
})->name("contact");

// Page à propos
Route::get('/apropos', function () {
    return view('static.apropos');
})->name("apropos");