<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home');
Route::view('/search', 'search');
Route::view('/company/{id}', 'documents.show');

Route::view('/login', 'auth.login');
Route::view('/register', 'auth.register');
Route::view('/profile', 'profile.index');