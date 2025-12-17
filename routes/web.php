<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
})->name("accueil");

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/home', function () {
    return view('home');
})->name("home");

Route::get('/contact', function () {
    return view('static.contact');
})->name("contact");

Route::get('/apropos', function () {
    return view('static.apropos');
})->name("apropos");

Route::get('/login', function () {
    return view('auth.login');
})->name("login");

Route::get('/register', function () {
    return view('auth.register');
})->name("register");