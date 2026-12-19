<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home');
Route::view('/search', 'search');
Route::view('/company/{id}', 'documents.show');
