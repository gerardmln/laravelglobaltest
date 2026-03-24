<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthorController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/random', function () {
    return view('random');
});

Route::resource('authors', AuthorController::class);
